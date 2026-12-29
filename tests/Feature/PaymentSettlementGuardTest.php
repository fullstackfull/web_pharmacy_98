<?php

namespace Tests\Feature;

use App\Models\PaymentRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Razorpay\Api\Api;
use Tests\Feature\Payments\GatewayTopUpTestCase;
use Tests\Support\RazorPayOfTheTest;

/**
 * Settlement guards on the payment gateways.
 *
 * All three gateways shared one flaw: the gateway's transaction id and the local payment id both
 * arrive as request parameters, and nothing checked that they belonged together. A genuine small
 * payment could therefore settle any other, more expensive order — repeatedly, since nothing
 * checked whether the record was already paid.
 *
 * RazorPay's callback was the worst of them: it never contacted RazorPay at all. It marked an order
 * paid from request parameters alone, so any logged-in customer could receive goods without paying
 * anything.
 *
 * The guards stand behind the address the gateway sends the customer back to, so every case comes in
 * there, with the test answering in the gateway's place, and reads whether the payment was settled:
 * this is the code standing between the store and free orders.
 */
class PaymentSettlementGuardTest extends GatewayTopUpTestCase
{
    protected const GATEWAY = 'bkash';

    protected const CURRENCY = 'BDT';

    protected const SETTINGS = [
        'app_key' => 'the-app-key-of-the-test', 'app_secret' => 'the-app-secret-of-the-test', 'username' => 'the-user-of-the-test',
        'password' => 'the-password-of-the-test',
    ];

    private const BKASH = 'https://tokenized.sandbox.bka.sh/v1.2.0-beta/tokenized/checkout';

    private function paymentRecord(float $amount = 100.00, string $currency = 'BDT', bool $paid = false): PaymentRequest
    {
        $this->theShopSellsIn(currency: $currency);
        $payment = $this->aWaitingTopUp(amount: $amount, currency: $currency);
        DB::table('payment_requests')->where('id', $payment->id)->update(['is_paid' => $paid]);

        return $payment->refresh();
    }

    /** Whether this return had the shop give the customer what the payment is for. */
    private function settles(callable $return): bool
    {
        $creditsBefore = DB::table('wallet_transactions')->count();
        $return();

        return DB::table('wallet_transactions')->count() > $creditsBefore;
    }

    // ---- bKash ----

    /** Whether the shop settles the record when the customer comes back and bKash says it executed this. */
    private function bkashSettles(PaymentRequest $payment, object $executed): bool
    {
        Http::fake([
            self::BKASH . '/token/grant' => Http::response(['statusCode' => '0000', 'id_token' => 'the-token-of-the-test'], 200),
            self::BKASH . '/execute' => Http::response(
                (array) $executed + ['statusCode' => '0000', 'transactionStatus' => 'Completed', 'merchantInvoiceNumber' => $payment->id . '-1'],
                200,
            ),
        ]);

        return $this->settles(fn () => $this->get("/payment/bkash/callback?payment_id={$payment->id}&paymentID=TR0011&status=success"));
    }

    public function test_bkash_accepts_a_payment_matching_the_record(): void
    {
        $payment = $this->paymentRecord(100.00, 'BDT');
        $executed = (object) ['amount' => '100.00', 'currency' => 'BDT', 'trxID' => 'TX1'];

        $this->assertTrue($this->bkashSettles($payment, $executed));
    }

    /** The core attack: pay a little, settle a lot. */
    public function test_bkash_refuses_a_cheaper_payment_against_an_expensive_order(): void
    {
        $payment = $this->paymentRecord(10000.00, 'BDT');
        $executed = (object) ['amount' => '1.00', 'currency' => 'BDT', 'trxID' => 'TX1'];

        $this->assertFalse($this->bkashSettles($payment, $executed));
    }

    public function test_bkash_refuses_a_different_currency(): void
    {
        $payment = $this->paymentRecord(100.00, 'BDT');
        $executed = (object) ['amount' => '100.00', 'currency' => 'USD', 'trxID' => 'TX1'];

        $this->assertFalse($this->bkashSettles($payment, $executed));
    }

    /** Replay: the same genuine payment must not settle an already-paid record again. */
    public function test_bkash_refuses_an_already_paid_record(): void
    {
        $payment = $this->paymentRecord(100.00, 'BDT', paid: true);
        $executed = (object) ['amount' => '100.00', 'currency' => 'BDT', 'trxID' => 'TX1'];

        $this->assertFalse($this->bkashSettles($payment, $executed));
    }

    public function test_bkash_refuses_a_response_with_no_amount(): void
    {
        $payment = $this->paymentRecord(100.00, 'BDT');
        $executed = (object) ['currency' => 'BDT', 'trxID' => 'TX1'];

        $this->assertFalse($this->bkashSettles($payment, $executed));
    }

    /** Minor-unit comparison, so float representation cannot make near-misses equal. */
    public function test_bkash_refuses_an_amount_that_is_close_but_not_equal(): void
    {
        $payment = $this->paymentRecord(100.00, 'BDT');
        $executed = (object) ['amount' => '99.99', 'currency' => 'BDT'];

        $this->assertFalse($this->bkashSettles($payment, $executed));
    }

    // ---- RazorPay ----

    /**
     * Whether the shop settles the record when the customer comes back from RazorPay with these fields.
     *
     * @param array<string, string> $returned
     * @param array<string, array<string, mixed>> $answers what RazorPay says when it is asked; to anything else its client throws
     */
    private function razorpaySettles(PaymentRequest $payment, array $returned, array $answers = []): bool
    {
        DB::table('payment_requests')->where('id', $payment->id)->update(['payment_method' => 'razor_pay']);
        DB::table('addon_settings')->updateOrInsert(['id' => 'razor_pay-of-the-test'], [
            'key_name' => 'razor_pay', 'settings_type' => 'payment_config', 'mode' => 'test', 'is_active' => 1,
            'test_values' => json_encode(['api_key' => 'the-api-key-of-the-test', 'api_secret' => 'the-api-secret-of-the-test']),
        ]);
        $this->app->bind(Api::class, static fn (): Api => new RazorPayOfTheTest($answers));

        return $this->settles(fn () => $this->posts("/payment/razor-pay/callback?payment_request_id={$payment->id}", $returned));
    }

    /** @return array<string, array<string, mixed>> RazorPay saying that it took the 100 rupees of this payment */
    private function razorpayTookTheMoneyOf(PaymentRequest $payment): array
    {
        return [
            'GET payments/pay_123' => ['id' => 'pay_123', 'amount' => 10000, 'currency' => 'INR', 'status' => 'captured', 'order_id' => 'order_123'],
            'GET orders/order_123' => ['id' => 'order_123', 'notes' => ['payment_request_id' => $payment->id]],
        ];
    }

    /** Without this one, the refusals below would also hold for a return that settles nothing at all. */
    public function test_razorpay_accepts_a_payment_it_says_it_took(): void
    {
        $payment = $this->paymentRecord(100.00, 'INR');

        $this->assertTrue($this->razorpaySettles($payment, ['razorpay_payment_id' => 'pay_123'], $this->razorpayTookTheMoneyOf($payment)));
    }

    /** The check that closes the replay: RazorPay's callback had no is_paid guard at all. */
    public function test_razorpay_refuses_an_already_paid_record(): void
    {
        $payment = $this->paymentRecord(100.00, 'INR', paid: true);

        $this->assertFalse($this->razorpaySettles($payment, ['razorpay_payment_id' => 'pay_123'], $this->razorpayTookTheMoneyOf($payment)));
    }

    public function test_razorpay_refuses_a_request_with_no_payment_id(): void
    {
        $payment = $this->paymentRecord(100.00, 'INR');

        $this->assertFalse($this->razorpaySettles($payment, [], $this->razorpayTookTheMoneyOf($payment)));
        $this->assertFalse($this->razorpaySettles($payment, ['razorpay_payment_id' => ''], $this->razorpayTookTheMoneyOf($payment)));
    }

    /**
     * Fails closed. With a RazorPay that cannot be reached the call to it throws, and an exception
     * must mean "not verified" rather than falling through to settlement.
     */
    public function test_razorpay_fails_closed_when_the_gateway_cannot_be_reached(): void
    {
        $payment = $this->paymentRecord(100.00, 'INR');

        $this->assertFalse($this->razorpaySettles($payment, ['razorpay_payment_id' => 'pay_nonexistent']));
    }
}
