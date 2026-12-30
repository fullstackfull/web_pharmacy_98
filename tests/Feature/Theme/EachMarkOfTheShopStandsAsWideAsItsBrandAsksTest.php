<?php

namespace Tests\Feature\Theme;

use App\Models\Order;
use App\Models\Seller;
use App\Models\Shop;
use App\Services\Documents\Paper;
use App\Services\SellerCenter\ShippingLabels;
use App\Services\Theme\AuraIdentity;
use App\Services\Theme\UploadedLogos;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Support\BootsTheStorefront;
use Tests\Support\BuildsFulfillmentSchema;
use Tests\Support\RestoresLanguageFiles;
use Tests\TestCase;

/**
 * A brand says how narrow its logo and its sign may be before their fine lines are lost, on a screen and in print. The look, the letters and the papers gave them a height alone, so
 * a logo that is as tall as it is wide stood at less than half of what it needs, and a long one the owner uploaded was pressed together to fit into a letter.
 */
final class EachMarkOfTheShopStandsAsWideAsItsBrandAsksTest extends TestCase
{
    use BootsTheStorefront;
    use BuildsFulfillmentSchema;
    use RestoresLanguageFiles;

    private const LOGO = [AuraIdentity::LOGO_SHAPE, AuraIdentity::LOGO_AT_LEAST];

    private const SIGN = [AuraIdentity::SIGN_SHAPE, AuraIdentity::SIGN_AT_LEAST];

    private const MILLIMETRES_OF_A_PIXEL = 25.4 / 96;

    private const MILLIMETRES_OF_A_POINT = 25.4 / 72;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->rememberLanguageFiles();
        $this->buildCoreSchema();
        $this->createTablesTheBootReads();
        DB::table('currencies')->insert(['id' => 1, 'name' => 'Riyal', 'symbol' => 'SAR', 'code' => 'SAR']);
        DB::table('business_settings')->insert(['type' => 'system_default_currency', 'value' => '1']);
        clearWebConfigCacheKeys();
    }

    protected function tearDown(): void
    {
        $this->restoreLanguageFiles();

        parent::tearDown();
    }

    /** @return array<string, array{string, string, array{float, int}}> */
    public static function placesOnAScreen(): array
    {
        return [
            'the foot of the site' => ['aura/css/signature.css', '.lk-foot__logo', self::LOGO],
            'the menu of a phone' => ['aura/css/signature.css', '.lk-nav__head .lk-logo img', self::LOGO],
            'the head of a phone' => ['aura/css/signature.css', '.lk-top__sign', self::SIGN],
            'the head of a phone, uploaded' => ['aura/css/signature.css', '.lk-logo.is-for-a-phone img', self::SIGN],
            'the rail of a panel' => ['aura-panels/css/panels.css', '.v2-rail-mark img', self::SIGN],
            'the menu of a panel' => ['aura-panels/css/panels.css', '.v2-brand-logo img', self::LOGO],
            'the door of a panel on a phone' => ['aura-panels/css/entry.css', '.k-entry__logo img', self::LOGO],
            'the invoice in its settings' => ['aura-panels/css/areas/settings.css', '.k-invoice__logo img', self::LOGO],
            'the head of the app in its settings' => ['aura-panels/css/areas/studio.css', '.k-sign__head>img', self::LOGO],
            'the card of a person' => ['aura-panels/css/areas/team.css', '.k-mycard__mark', self::SIGN],
        ];
    }

    /** @param  array{float, int}  $mark  how wide it is to its height, and how wide it stands at least */
    #[DataProvider('placesOnAScreen')]
    public function test_no_mark_is_drawn_narrower_than_the_brand_allows(string $sheet, string $place, array $mark): void
    {
        [$shape, $atLeast] = $mark;
        preg_match_all('~' . preg_quote($place, '~') . '[^{}]*\{([^{}]*)\}~', (string) file_get_contents(public_path("assets/{$sheet}")), $rules);
        $heights = preg_filter('~^(?:.*;)?(?:max-)?height:([\d.]+)px.*$~s', '$1', $rules[1]);

        $this->assertNotEmpty($heights, "{$sheet} says how tall {$place} is");
        foreach ($heights as $rule => $height) {
            $room = preg_match('~(?:^|;)max-width:([\d.]+)px~', $rules[1][$rule], $most) === 1 ? (float) $most[1] : INF;
            $this->assertGreaterThanOrEqual($atLeast, min($height * $shape, $room), $rules[0][$rule]);
        }
    }

    /** @return array<string, array{?array{int, int}}> */
    public static function logosOfALetter(): array
    {
        $long = 600;

        return ['the one the look is drawn with' => [null], 'the same one, uploaded' => [[$long, (int) round($long / AuraIdentity::LOGO_SHAPE)]], 'a long one, uploaded' => [[$long, 120]]];
    }

    /** @param  ?array{int, int}  $uploaded */
    #[DataProvider('logosOfALetter')]
    public function test_the_logo_of_a_letter_is_wide_enough_and_keeps_its_shape(?array $uploaded): void
    {
        if ($uploaded !== null) {
            $this->theOwnerUploads(...$uploaded);
        }

        $letter = Blade::render('<x-letter.frame>words</x-letter.frame>');

        $this->assertSame(1, preg_match('~<img id="view-mail-logo" src="([^"]*)" height="(\d+)"[^>]*height:auto;max-width:(\d+)px;max-height:\2px~', $letter, $logo), $letter);
        $this->assertSame($uploaded !== null, str_ends_with($logo[1], 'company/a-logo.png'));
        [$wide, $tall] = $uploaded ?? getimagesize(public_path('assets/aura/mail/logo-on-light.png'));
        $drawn = $logo[2] * $wide / $tall;
        $this->assertGreaterThanOrEqual(AuraIdentity::LOGO_AT_LEAST, $drawn);
        $this->assertLessThanOrEqual((int) $logo[3], $drawn, 'a logo wider than its place is pressed together');
    }

    /** @return array<string, array{string}> */
    public static function papers(): array
    {
        return ['a list' => ['<x-paper title="Orders">words</x-paper>'], 'an invoice' => ['<x-paper.invoice-head title="Invoice" number="12"/>']];
    }

    #[DataProvider('papers')]
    public function test_the_logo_of_a_paper_is_as_wide_as_the_brand_asks_in_print(string $paper): void
    {
        $sheet = Paper::sheet();
        $sheet->WriteHTML(Blade::render($paper));

        [$logo] = $this->picturesOn($sheet->Output('', 'S'));

        $this->assertGreaterThanOrEqual(AuraIdentity::LOGO_IN_PRINT_AT_LEAST, $logo['wide']);
    }

    public function test_the_logo_of_a_label_is_as_wide_as_the_brand_asks_and_stands_clear_of_the_line_below_it(): void
    {
        $label = app(ShippingLabels::class)->pdf(collect([$this->anOrder()]));

        [$logo] = $this->picturesOn($label);

        $this->assertGreaterThanOrEqual(AuraIdentity::LOGO_IN_PRINT_AT_LEAST, $logo['wide']);
        $this->assertGreaterThan(2, $logo['room_below'], 'the line runs through the last word of the logo');
        $this->assertSame(1, $this->papersOf($label), 'a label is one paper');
    }

    public function test_an_order_with_long_addresses_keeps_the_money_the_courier_collects_on_the_same_label(): void
    {
        $lineOf = static fn (string $words): string => str_replace(' ', "\u{A0}", $words);
        $order = $this->anOrder()->forceFill([
            'order_amount' => 50000, 'payment_method' => 'cash_on_delivery', 'payment_status' => 'unpaid',
            'shipping_address_data' => json_encode([
                'contact_person_name' => 'زينب عبد الكريم', 'phone' => '+966500000001', 'country' => 'بلد', 'city' => 'مدينة', 'state' => 'منطقة', 'district' => 'حي', 'national_address' => 'ABCD1234',
                'address' => implode(' ', array_fill(0, 4, $lineOf('شارع النور بناء رقم 12 الطابق الثالث'))),
            ]),
        ]);
        $shop = (new Shop())->forceFill(['name' => 'بيت الجمال', 'contact' => '+966500000002', 'address' => implode(' ', array_fill(0, 2, $lineOf('شارع الحمراء بناء رقم 4 الطابق الأول يمينًا')))]);
        $order->setRelation('seller', (new Seller())->setRelation('shop', $shop));

        foreach (['rtl', 'ltr'] as $direction) {
            session(['direction' => $direction]);

            $this->assertSame(1, $this->papersOf(app(ShippingLabels::class)->pdf(collect([$order]))), $direction);
        }
    }

    public function test_the_logo_of_a_receipt_is_as_wide_as_the_brand_asks_in_print(): void
    {
        $receipt = view('partials.till._receipt', ['order' => $this->anOrder(), 'isOnlyRead' => true])->render();

        $this->assertSame(1, preg_match('~<img src="[^"]*/aura/(?:brand/aura-logo-on-light\.svg|mail/logo-on-light\.png)"[^>]*style="--k-logo: (\d+)px"~', $receipt, $logo), $receipt);
        $this->assertMatchesRegularExpression('~\.k-receipt\.k-receipt header img\{[^}]*height:var\(--k-logo~', (string) file_get_contents(public_path('assets/aura-panels/css/areas/till.css')));
        $this->assertGreaterThanOrEqual(AuraIdentity::LOGO_IN_PRINT_AT_LEAST, $logo[1] * AuraIdentity::LOGO_SHAPE * self::MILLIMETRES_OF_A_PIXEL);
    }

    private function theOwnerUploads(int $width, int $height): void
    {
        ob_start();
        imagepng(imagecreatetruecolor($width, $height));
        Storage::disk('public')->put('company/a-logo.png', (string) ob_get_clean());
        DB::table('business_settings')->insert([
            ['type' => 'company_web_logo', 'value' => json_encode(['image_name' => 'a-logo.png', 'storage' => 'public'])],
            ['type' => UploadedLogos::SETTING, 'value' => '1'],
        ]);
        clearWebConfigCacheKeys();
    }

    private function anOrder(): Order
    {
        return (new Order())
            ->forceFill(['id' => 100, 'created_at' => '2026-12-01 10:00:00', 'order_amount' => 5, 'payment_method' => 'cash', 'payment_status' => 'paid'])
            ->setRelations(['orderDetails' => collect(), 'details' => collect(), 'customer' => null, 'seller' => null, 'shippingAddress' => null]);
    }

    private function papersOf(string $pdf): int
    {
        return (int) preg_match_all('~/Type /Page\b(?!s)~', $pdf);
    }

    /**
     * The pictures of the first page that has one, in millimetres: how wide each is, and how much room there is to the next line drawn below it.
     *
     * @return list<array{wide: float, room_below: float}>
     */
    private function picturesOn(string $pdf): array
    {
        preg_match_all('/stream\r?\n(.*?)endstream/s', $pdf, $streams);
        foreach ($streams[1] as $stream) {
            $drawn = (string) @gzuncompress($stream);
            if (preg_match_all('~q ([\d.]+) 0 0 [\d.]+ [\d.]+ ([\d.]+) cm /I\d+ Do~', $drawn, $pictures, PREG_SET_ORDER) > 0) {
                preg_match_all('~[\d.]+ ([\d.]+) m [\d.]+ \1 l~', $drawn, $lines);

                return array_map(static fn (array $picture): array => [
                    'wide' => $picture[1] * self::MILLIMETRES_OF_A_POINT,
                    'room_below' => ($picture[2] - max([0, ...array_filter($lines[1], static fn (string $line): bool => $line < $picture[2] + 1)])) * self::MILLIMETRES_OF_A_POINT,
                ], $pictures);
            }
        }

        $this->fail('the paper has no picture');
    }
}
