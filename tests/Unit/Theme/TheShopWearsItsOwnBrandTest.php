<?php

namespace Tests\Unit\Theme;

use App\Services\Theme\AuraIdentity;
use App\Services\Theme\Experience\ExperienceContract;
use Illuminate\Support\Facades\File;
use Symfony\Component\Process\Process;
use Tests\TestCase;

/** The brand of the shop is written once, in brand/brand.json. Everything drawn with it holds what it says, and nothing a person meets is of another shop. */
class TheShopWearsItsOwnBrandTest extends TestCase
{
    /** Where a person meets the shop: its code, its words, its pages and what it serves of its look. */
    private const MET = ['app', 'brand', 'config', 'database/seeders', 'Modules', 'resources', 'routes', 'public/assets/aura', 'public/assets/aura-panels', 'public/json', 'public/firebase-messaging-sw.js', 'public/robots.txt', 'robots.txt', 'installation'];

    /** The platform's first shop and those that stand on it, each by the names nobody else has. */
    private const SHOPS = [
        'lavkoo' => ['lavkoo', 'لافكو', 'pharmacyksa', 'missjz'],
        'iraq' => ['irqcosmetics', 'irq cosmetics', 'iraqcosmetics'],
        'syria' => ['pharmacysyria', 'syriapharmacy', 'syria cosmetics'],
        'cartsyria' => ['cartsyria', 'cart syria', 'كارت سوريا'],
        'daralarous' => ['daralarous', 'dar al arous', 'dar alarous', 'دار العروس'],
        'kwit' => ['pharmacykw', 'kwcosmetics', 'kuwait cosmetics'],
        'juvilab' => ['juvelab', 'juvilab', 'جوفلاب'],
    ];

    /** The colours of the platform's first shop, by which its look is known at a glance. */
    private const COLOURS_OF_ANOTHER = ['053522', 'f7f4ea', 'c9a77e', 'c7d3c2', 'd9a3ad'];

    public function test_every_file_of_the_look_is_as_the_brand_asks(): void
    {
        $check = new Process([PHP_BINARY, 'scripts/brand/apply.php', '--check'], base_path());
        $check->run();

        $this->assertSame(0, $check->getExitCode(), $check->getOutput() . $check->getErrorOutput());
    }

    public function test_the_look_starts_from_the_colours_and_the_letters_of_the_brand(): void
    {
        $brand = $this->brand();
        $look = ExperienceContract::defaults();

        foreach (['light', 'dark'] as $hour) {
            $this->assertEquals(array_map(strtoupper(...), $brand['roles'][$hour]), array_map(strtoupper(...), array_intersect_key($look[$hour], $brand['roles'][$hour])), $hour);
        }
        $this->assertSame([$brand['name']['en'], $brand['name']['ar'], $brand['fonts']['ar']['name'], $brand['fonts']['en']['name']], [AuraIdentity::NAME, AuraIdentity::NAME_IN_ARABIC, AuraIdentity::ARABIC, AuraIdentity::LATIN]);
    }

    public function test_no_other_shop_is_named_and_none_lends_its_colours(): void
    {
        $names = array_merge(...array_values(array_diff_key(self::SHOPS, [$this->brand()['key'] => true])));
        $theirs = '/' . implode('|', array_map(static fn (string $name): string => preg_quote($name, '/'), $names)) . '|\b(?:' . implode('|', self::COLOURS_OF_ANOTHER) . ')\b/iu';
        $found = [];

        foreach ($this->filesMet() as $file) {
            foreach (preg_grep($theirs, file($file) ?: []) ?: [] as $line => $said) {
                $found[] = str_replace(base_path() . '/', '', $file) . ':' . ($line + 1) . ' ' . mb_strcut(trim($said), 0, 120);
            }
        }

        $this->assertSame([], $found);
    }

    /** @return iterable<string> */
    private function filesMet(): iterable
    {
        foreach (array_map(base_path(...), self::MET) as $place) {
            foreach (is_dir($place) ? File::allFiles($place) : array_filter([$place], is_file(...)) as $file) {
                if (preg_match('/\.(php|css|scss|js|json|svg|txt|html|md|csv|xml)$/', (string) $file) === 1) {
                    yield (string) $file;
                }
            }
        }
    }

    /** @return array<string, mixed> */
    private function brand(): array
    {
        return json_decode((string) file_get_contents(base_path('brand/brand.json')), true, flags: JSON_THROW_ON_ERROR);
    }
}
