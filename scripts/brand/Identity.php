<?php

/**
 * Who the shop is, written from `brand/brand.json` into the two files the site reads it from: a class for the server and a sheet for the look. Nothing else of the
 * site names a letter family, the shape of the logo or the shop itself.
 */
final class Identity
{
    public const SERVER = 'app/Services/Theme/AuraIdentity.php';

    public const LOOK = 'resources/assets/aura/_identity.scss';

    /** The drawings kept in `brand/logo`, and where the site serves each. */
    public const SERVED = [
        'on-light.svg' => 'public/assets/aura/brand/aura-logo-on-light.svg',
        'on-dark.svg' => 'public/assets/aura/brand/aura-logo-on-dark.svg',
        'sign-on-light.svg' => 'public/assets/aura/brand/aura-monogram-on-light.svg',
        'sign-on-dark.svg' => 'public/assets/aura/brand/aura-monogram-on-dark.svg',
        'app-icon.png' => 'public/assets/aura/brand/app-icon.png',
        'favicon-32.png' => 'public/assets/aura/brand/favicon-32.png',
        'share-1200x630.png' => 'public/assets/aura/brand/share-1200x630.png',
        'on-light.png' => 'public/assets/aura/mail/logo-on-light.png',
        'on-dark.png' => 'public/assets/aura/mail/logo-on-dark.png',
    ];

    /** @param  array<string, mixed>  $brand
     *  @return list<string> the files of the letters the site asks for */
    public static function letters(array $brand): array
    {
        ['ar' => $arabic, 'en' => $latin] = $brand['fonts'];

        return array_map(fn (string $file): string => "public/assets/aura/fonts/{$file}", [
            ...array_map(fn (int $weight): string => "{$arabic['file']}-arabic-{$weight}-normal.woff2", [400, 500, 700, 800]),
            ...array_map(fn (int $weight): string => "{$arabic['file']}-latin-{$weight}-normal.woff2", [400, 500, 700]),
            "{$latin['file']}-latin-wght-normal.woff2", "{$arabic['static']}-Regular.ttf", "{$arabic['static']}-Bold.ttf",
        ]);
    }

    /** @param  array<string, mixed>  $brand */
    public static function server(array $brand): string
    {
        ['ar' => $arabic, 'en' => $latin] = $brand['fonts'];
        ['on_light' => $logo, 'sign_on_light' => $sign] = $brand['logos'];
        ['header' => $head, 'least' => $least] = $brand;
        $measure = implode(' ', array_map(fn (string $name, string $value): string => "{$name}: {$value};", array_keys($arabic['measure'] ?? []), $arabic['measure'] ?? []));
        $lines = [
            ['Who this shop is. Written by scripts/brand/apply.php from brand/brand.json: change that file, never this one.', []],
            [null, ['NAME' => $brand['name']['en'], 'NAME_IN_ARABIC' => $brand['name']['ar'], 'SHORT_NAME' => $brand['name']['short']]],
            ['The letters of a page in Arabic. The files of the site are called after FILE, those of the printed documents after STATIC; ID is the word the studio and the documents know the family by, MEASURE what sets it to the measure the look was drawn in.', [
                'ARABIC' => $arabic['name'], 'ARABIC_FILE' => $arabic['file'], 'ARABIC_STATIC' => $arabic['static'], 'ARABIC_ID' => $arabic['id'], 'ARABIC_MEASURE' => $measure,
            ]],
            ['The letters of a page in English.', ['LATIN' => $latin['name'], 'LATIN_FILE' => $latin['file'], 'LATIN_ID' => $latin['id']]],
            ['How wide the whole logo and the small sign are to their height, and how wide each of them stands at least, in points of a screen and on paper in millimetres; 0 where the brand asks for nothing.', [
                'LOGO_SHAPE' => self::shape($logo), 'SIGN_SHAPE' => self::shape($sign), 'LOGO_AT_LEAST' => (int) ($least['logo'] ?? 0), 'SIGN_AT_LEAST' => (int) ($least['sign'] ?? 0),
                'LOGO_IN_PRINT_AT_LEAST' => (int) ($least['logo_in_print_mm'] ?? round(($least['logo'] ?? 0) * 25.4 / 96)),
            ]],
            ['What stands at the head of the site, `logo` or `monogram`, and how tall.', ['HEAD' => $head['use'] === 'logo' ? 'logo' : 'monogram', 'HEAD_HEIGHT' => (int) $head['height']]],
        ];

        $body = [];
        foreach (array_slice($lines, 1) as [$says, $constants]) {
            $body[] = ($says === null ? '' : "    /** {$says} */\n") . implode('', array_map(
                fn (string $name, string|int|float $value): string => "    public const {$name} = " . (is_string($value) ? "'" . addcslashes($value, "'\\") . "'" : json_encode($value)) . ";\n",
                array_keys($constants),
                $constants,
            ));
        }

        return "<?php\n\nnamespace App\\Services\\Theme;\n\n/** {$lines[0][0]} */\nfinal class AuraIdentity\n{\n" . implode("\n", $body) . "}\n";
    }

    /** @param  array<string, mixed>  $brand */
    public static function look(array $brand): string
    {
        ['ar' => $arabic, 'en' => $latin] = $brand['fonts'];
        ['on_light' => $logo, 'sign_on_light' => $sign] = $brand['logos'];
        ['header' => $head, 'least' => $least] = $brand;
        $measure = $arabic['measure'] ?? [];
        $size = fn (string $of): string => $measure[$of] ?? 'null';

        return "// Who this shop is. Written by scripts/brand/apply.php from brand/brand.json: change that file, never this one.\n"
            . "\$arabic: \"{$arabic['name']}\"; \$arabic-file: \"{$arabic['file']}\"; \$arabic-stand-in: {$arabic['stand_in']};\n"
            . "\$latin: \"{$latin['name']}\"; \$latin-file: \"{$latin['file']}\"; \$latin-stand-in: {$latin['stand_in']};\n"
            . "// What sets the Arabic letters to the measure the look was drawn in; null says nothing.\n"
            . "\$arabic-size: {$size('size-adjust')}; \$arabic-ascent: {$size('ascent-override')}; \$arabic-descent: {$size('descent-override')}; \$arabic-gap: {$size('line-gap-override')};\n"
            . "// How wide the whole logo and the small sign are to their height; how wide each of them stands at least; how tall the one at the head of the site stands.\n"
            . '$logo-shape: ' . self::shape($logo) . '; $sign-shape: ' . self::shape($sign) . '; $logo-at-least: ' . (int) ($least['logo'] ?? 0) . 'px; $sign-at-least: ' . (int) ($least['sign'] ?? 0) . 'px; $head-height: ' . (int) $head['height'] . "px;\n"
            . "// How tall they have to be to stand that wide.\n"
            . "\$logo-least-height: ceil(\$logo-at-least / \$logo-shape); \$sign-least-height: ceil(\$sign-at-least / \$sign-shape);\n";
    }

    /** @param  array{width: int|float, height: int|float}  $drawing */
    private static function shape(array $drawing): float
    {
        return round($drawing['width'] / $drawing['height'], 3);
    }
}
