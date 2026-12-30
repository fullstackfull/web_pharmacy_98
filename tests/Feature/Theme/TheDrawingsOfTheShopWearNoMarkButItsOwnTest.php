<?php

namespace Tests\Feature\Theme;

use App\Services\Catalog\ShopWindow;
use App\Services\Theme\AuraIdentity;
use App\Services\Theme\SectionRegistry;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Support\OpensRealWebsitePages;
use Tests\TestCase;

/**
 * The look was drawn for a shop whose mark is two linked rings, and that mark stood in drawings of this shop: on the stamp of the contact page, over the door of the drawn shop, on
 * the parcel and the bank card of a seller, and as an endless loop where a window or a phone shows the icon of the shop.
 */
final class TheDrawingsOfTheShopWearNoMarkButItsOwnTest extends TestCase
{
    use OpensRealWebsitePages;

    private const WINDOW = '#<div class="k-window__bar"[^>]*>\s*<img src="([^"]*)"#';

    private const LOCK_SCREEN = '#<header class="k-ringing__head">\s*<img src="([^"]*)"#';

    protected function setUp(): void
    {
        parent::setUp();

        $this->buildTheWebsite();
        $this->bootTheWebsite();
        View::getFinder()->prependLocation(base_path('tests/Support/panel-views'));
        $this->withViewErrors([]);
    }

    protected function tearDown(): void
    {
        $this->dropTheWebsite();
        Cache::flush();

        parent::tearDown();
    }

    public function test_the_stamp_on_the_letter_of_the_contact_page_bears_the_sign_of_the_shop(): void
    {
        $page = $this->get(route('contacts'))->assertOk()->getContent();

        $this->assertStringEndsWith('/assets/aura/brand/aura-monogram-on-light.svg', $this->addressIn($page, '#<div class="lk-letter__stamp".*?<img src="([^"]*)"#s'));
        $this->assertSame(1, preg_match('~\.lk-letter__stamp>img\{width:([\d.]+)px~', (string) file_get_contents(public_path('assets/aura/css/areas/pages.css')), $wide));
        $this->assertGreaterThanOrEqual(AuraIdentity::SIGN_AT_LEAST, (float) $wide[1]);
        $this->assertHoldsNoLinkedRings($page);
    }

    /** @return array<string, array{string, array<string, mixed>}> */
    public static function windowsDrawnInThePanel(): array
    {
        return [
            'a banner on the page it is made for' => ['admin-views.banner.partials._seen', ['picture' => null, 'bannerTypes' => []]],
            'the banners as the shop shows them' => ['admin-views.banner.theme-layout', ['groups' => [['page' => 'home', 'status' => 'published', 'type' => 'banner_strip', 'label' => 'A strip', 'cards' => []]], 'placements' => []]],
            'a product as a customer meets it' => ['admin-views.product.making._stage', []],
            'the foot of the site' => ['admin-views.business-settings.partials._shopfront', []],
        ];
    }

    #[DataProvider('windowsDrawnInThePanel')]
    public function test_a_window_drawn_in_the_panel_shows_the_icon_the_tab_of_the_shop_has(string $view, array $with): void
    {
        $this->assertStringEndsWith('/assets/aura/brand/favicon-32.png', $this->addressIn(view($view, $with)->render(), self::WINDOW));

        Storage::fake('public')->put('company/the-icon-of-the-owner.png', 'a picture');
        DB::table('business_settings')->updateOrInsert(['type' => 'company_fav_icon'], ['value' => 'the-icon-of-the-owner.png']);
        Cache::flush();

        $this->assertStringEndsWith('company/the-icon-of-the-owner.png', $this->addressIn(view($view, $with)->render(), self::WINDOW));
    }

    public function test_a_message_on_the_drawn_phone_comes_from_the_app_of_the_shop(): void
    {
        $this->assertStringEndsWith('/assets/aura/brand/app-icon.png', $this->addressIn(view('admin-views.notification.partials._phone')->render(), self::LOCK_SCREEN));
    }

    public function test_no_ornament_of_the_panels_holds_two_linked_rings(): void
    {
        $counted = array_fill_keys([ShopWindow::FOR_SALE, ShopWindow::LOW, ShopWindow::SOLD_OUT, ShopWindow::HIDDEN, ShopWindow::WAITING, ShopWindow::SENT_BACK], 1);
        $method = (object) ['is_default' => 1, 'is_active' => 1, 'method_name' => 'Shop account', 'method_info' => [], 'withdraw_method' => (object) ['method_name' => 'Bank']];

        foreach ([
            ['vendor-views.auth.partials._shop-front', []],
            ['vendor-views.product.partials.list._window', ['window' => $counted + ['goods' => collect()], 'atWindow' => null, 'type' => 'all', 'list' => static fn (array $asked): string => '/']],
            ['vendor-views.profile.partials._bank-card', ['vendor' => (object) ['bank_name' => 'A bank']]],
            ['vendor-views.shop.partials._pay-card', ['method' => $method]],
        ] as [$view, $with]) {
            $this->assertHoldsNoLinkedRings(view($view, $with)->render());
        }

        foreach (app(SectionRegistry::class)->catalogue(null) as $family) {
            foreach ($family['types'] as $kind => $type) {
                $this->assertHoldsNoLinkedRings(Blade::render('<x-k.shape :$kind :$of />', ['kind' => $kind, 'of' => $type['preview'] ?? 'block']));
            }
        }
    }

    /** Two rings of one size in one drawing that cross each other. */
    private function assertHoldsNoLinkedRings(string $html): void
    {
        $this->assertGreaterThan(0, preg_match_all('#<svg\b.*?</svg>#s', $html, $drawings));

        foreach ($drawings[0] as $drawing) {
            preg_match_all('#<circle\b[^>]*?\bcx="([\d.]+)" cy="([\d.]+)" r="([\d.]+)"#', $drawing, $rings, PREG_SET_ORDER);
            foreach ($rings as $place => [, $x, $y, $r]) {
                foreach (array_slice($rings, $place + 1) as [, $otherX, $otherY, $otherR]) {
                    $apart = hypot($x - $otherX, $y - $otherY);
                    $this->assertFalse($r === $otherR && $apart > 0 && $apart < 2 * $r, $drawing);
                }
            }
        }
    }

    private function addressIn(string $html, string $where): string
    {
        $this->assertSame(1, preg_match($where, $html, $found), "nothing in the page answers {$where}");

        return html_entity_decode($found[1]);
    }
}
