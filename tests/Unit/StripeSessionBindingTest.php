<?php

namespace Tests\Unit;

use Illuminate\Support\Facades\DB;
use Ramsey\Uuid\Uuid;
use stdClass;
use Stripe\ApiRequestor;
use Stripe\HttpClient\ClientInterface;
use Tests\Feature\Payments\GatewayTopUpTestCase;

/**
 * Regression tests for the Stripe payment-settlement bypass.
 *
 * Before the fix, success() verified that the session in `payment_session_id` was paid, then marked
 * whatever record `payment_id` pointed at as paid — with no link between the two. Both are
 * attacker-supplied query parameters, so one genuinely-paid session could settle any other payment
 * (e.g. a $1 session settling a $5,000 order) and could be replayed indefinitely.
 *
 * The check stands behind the address Stripe sends the customer back to, so every case comes in there, with the test answering in
 * Stripe's place, and reads whether the payment was settled.
 */
class StripeSessionBindingTest extends GatewayTopUpTestCase
{
    protected const GATEWAY = 'stripe';

    protected const CURRENCY = 'USD';

    protected const SETTINGS = ['api_key' => 'the-key-of-the-test', 'published_key' => 'the-public-key-of-the-test'];

    protected function tearDown(): void
    {
        ApiRequestor::setHttpClient(null);

        parent::tearDown();
    }

    /** Whether the shop settles this payment when a customer comes back with this session, which Stripe says was paid. */
    private function check(object $session, object $payment): bool
    {
        $waiting = $this->aWaitingTopUp(amount: $payment->payment_amount, currency: $payment->currency_code);
        $id = $this->keptAs($payment->id);
        DB::table('payment_requests')->where('id', $waiting->id)->update(['id' => $id]);

        $madeFor = isset($session->metadata->payment_id) ? ['payment_id' => $this->keptAs($session->metadata->payment_id)] : new stdClass();
        ApiRequestor::setHttpClient($this->stripeAnswering([
            'id' => 'cs_of_the_test', 'object' => 'checkout.session', 'payment_status' => 'paid', 'status' => 'complete', 'payment_intent' => 'pi_of_the_test',
            'metadata' => $madeFor,
        ] + (array) $session));
        $this->get("/payment/stripe/success?payment_session_id=cs_of_the_test&payment_id={$id}");

        return (bool) DB::table('payment_requests')->where('id', $id)->value('is_paid');
    }

    /** The shop knows its payments by a uuid, and the cases name theirs in words. */
    private function keptAs(string $name): string
    {
        return Uuid::uuid5(Uuid::NAMESPACE_URL, $name)->toString();
    }

    private function stripeAnswering(array $session): ClientInterface
    {
        return new class ($session) implements ClientInterface {
            public function __construct(private readonly array $session)
            {
            }

            public function request($method, $absUrl, $headers, $params, $hasFile): array
            {
                return [json_encode($this->session), 200, []];
            }
        };
    }

    private function paidSession(array $overrides = []): object
    {
        return (object) array_merge([
            'amount_total' => 5000,          // $50.00 in minor units
            'currency'     => 'usd',
            'metadata'     => (object) ['payment_id' => 'pay-1'],
        ], $overrides);
    }

    private function payment(array $overrides = []): object
    {
        return (object) array_merge([
            'id'             => 'pay-1',
            'payment_amount' => 50.00,
            'currency_code'  => 'USD',
        ], $overrides);
    }

    public function test_matching_session_and_payment_is_accepted(): void
    {
        $this->assertTrue($this->check($this->paidSession(), $this->payment()));
    }

    /** The core attack: a valid cheap session must not settle an expensive payment. */
    public function test_cheap_session_cannot_settle_an_expensive_payment(): void
    {
        $cheapSession = $this->paidSession(['amount_total' => 100, 'metadata' => (object) ['payment_id' => 'pay-999']]);
        $expensivePayment = $this->payment(['id' => 'pay-999', 'payment_amount' => 5000.00]);

        $this->assertFalse($this->check($cheapSession, $expensivePayment));
    }

    /** Replay: a session bound to one payment must not settle a different payment. */
    public function test_session_bound_to_another_payment_is_rejected(): void
    {
        $session = $this->paidSession(['metadata' => (object) ['payment_id' => 'pay-1']]);
        $otherPayment = $this->payment(['id' => 'pay-2']);

        $this->assertFalse($this->check($session, $otherPayment));
    }

    public function test_currency_mismatch_is_rejected(): void
    {
        $session = $this->paidSession(['currency' => 'usd']);
        $payment = $this->payment(['currency_code' => 'KWD']);

        $this->assertFalse($this->check($session, $payment));
    }

    /**
     * Sessions created before the fix carry no metadata; they must still be accepted when the
     * amount matches, so in-flight checkouts are not broken by the deploy.
     */
    public function test_legacy_session_without_metadata_is_accepted_when_amount_matches(): void
    {
        $legacy = $this->paidSession(['metadata' => (object) []]);

        $this->assertTrue($this->check($legacy, $this->payment()));
    }

    /** ...but a legacy session with the wrong amount is still refused. */
    public function test_legacy_session_with_wrong_amount_is_still_rejected(): void
    {
        $legacy = $this->paidSession(['metadata' => (object) [], 'amount_total' => 100]);

        $this->assertFalse($this->check($legacy, $this->payment()));
    }

    public function test_cent_rounding_is_handled_exactly(): void
    {
        $session = $this->paidSession(['amount_total' => 1999]);
        $payment = $this->payment(['payment_amount' => 19.99]);

        $this->assertTrue($this->check($session, $payment));
    }

    public function test_currency_case_difference_is_not_a_mismatch(): void
    {
        $session = $this->paidSession(['currency' => 'USD']);
        $payment = $this->payment(['currency_code' => 'usd']);

        $this->assertTrue($this->check($session, $payment));
    }
}
