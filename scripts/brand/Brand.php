<?php

/**
 * The look of this shop as `brand/brand.json` writes it, and the way from there to the files that are drawn with it.
 *
 * `brand/palette.json` lists the colours of the drawings: each as it is written in the files today, and beside it what the drawing asked for, which is either one of
 * the brand's named colours ("roles.light.primary") or a family with a light, a strength and a lean ({@see Paint}). Whoever changes the brand changes `brand.json`
 * alone; {@see Brand::redraw()} finds the new colour of each and writes it wherever the old one stands. The fifteen colours of the day and of the night stand in the
 * contract of the themes by their place, so they are written there by their place.
 */
final class Brand
{
    public const BRAND = 'brand/brand.json';

    public const PALETTE = 'brand/palette.json';

    public const ROLES = [
        'primary', 'on_primary', 'accent', 'on_accent', 'background', 'surface', 'surface_alt', 'text', 'muted_text', 'border', 'highlight', 'success', 'warning', 'error',
        'glass_tint',
    ];

    /** Every way a colour is written in the sources: #aabbcc, #aabbccdd, rgb(1 2 3 / .4), %23aabbcc in a drawing within a sheet, 0xFFAABBCC, -rgb: 1, 2, 3 and 'AABBCC'. */
    public const WRITTEN = '/(?<![\w&\/-])#(?<hex>[0-9a-fA-F]{6})(?<alpha>[0-9a-fA-F]{2})?(?![\w-])'
        . '|(?<open>rgba?\(\s*)(?<r>\d{1,3})(?<s1>[\s,]+)(?<g>\d{1,3})(?<s2>[\s,]+)(?<b>\d{1,3})(?![\d.%])'
        . '|(?<code>%23)(?<drawn>[0-9a-fA-F]{6})\b'
        . '|(?<dart>\b0x[0-9a-fA-F]{2})(?<argb>[0-9a-fA-F]{6})\b'
        . '|(?<named>-rgb:\s*)(?<nr>\d{1,3})(?<n1>,\s*)(?<ng>\d{1,3})(?<n2>,\s*)(?<nb>\d{1,3})'
        . '|(?<=[\'"])(?<bare>[0-9A-F]{6})(?=[\'"])/';

    private const DRAWN = ['scss', 'css', 'js', 'php', 'svg', 'dart', 'json', 'xml', 'html', 'py'];

    /** @var array<string, mixed> */
    public readonly array $brand;

    /** @var array{what_this_is: string, contract: string, files: list<string>, colours: list<array{0: string, 1: string, 2?: float, 3?: float, 4?: float}>} */
    private array $palette;

    private readonly Paint $paint;

    public function __construct(private readonly string $root)
    {
        $this->brand = $this->json(self::BRAND);
        $this->palette = $this->json(self::PALETTE);
        $this->paint = new Paint($this->brand['families']);
    }

    /** @return array<string, string> file => what it should hold, for each file that holds something else */
    public function redraw(): array
    {
        $colours = $this->colours();
        $changed = [];

        if (($this->palette['contract'] ?? '') !== '') {
            $before = (string) file_get_contents("{$this->root}/{$this->palette['contract']}");
            $after = self::contract($before, $this->brand['roles']);
            if ($after !== $before) {
                $changed[$this->palette['contract']] = $after;
            }
        }

        foreach (self::filesOf($this->root, $this->palette['files']) as $file) {
            if ($file === ($this->palette['contract'] ?? '')) {
                continue;
            }
            $before = (string) file_get_contents("{$this->root}/{$file}");
            $after = self::repaint($before, $colours);
            if ($after !== $before) {
                $changed[$file] = $after;
            }
        }

        foreach ($this->palette['colours'] as $i => $row) {
            $this->palette['colours'][$i][0] = $colours[$row[0]];
        }
        $written = self::written($this->palette);
        if ($written !== (string) file_get_contents($this->root . '/' . self::PALETTE)) {
            $changed[self::PALETTE] = $written;
        }

        return $changed;
    }

    /** @return array<string, string> the colour that stands in the files today => the one the brand asks for */
    private function colours(): array
    {
        $now = array_column($this->palette['colours'], 0);

        return array_combine($now, self::apart(array_map(fn (array $row): string => $this->asked($row), $this->palette['colours']), named: count(array_filter($this->palette['colours'], fn (array $row): bool => !isset($row[2])))));
    }

    /**
     * The two palettes of the contract, which holds the thirty colours one after another: the day's fifteen and the night's, in the order of {@see Brand::ROLES}.
     *
     * @param  array{light: array<string, string>, dark: array<string, string>}  $roles
     */
    public static function contract(string $text, array $roles): string
    {
        $asked = [];
        foreach (['light', 'dark'] as $scheme) {
            foreach (self::ROLES as $role) {
                $asked[] = strtoupper($roles[$scheme][$role]);
            }
        }
        if (preg_match_all('/#[0-9A-F]{6}\b/', $text) !== count($asked)) {
            throw new RuntimeException('The contract of the themes does not hold the thirty colours of the day and the night any more');
        }

        $i = 0;

        return (string) preg_replace_callback('/#[0-9A-F]{6}\b/', function () use ($asked, &$i): string {
            return $asked[$i++];
        }, $text);
    }

    /** @param  array{0: string, 1: string, 2?: float, 3?: float, 4?: float}  $row */
    private function asked(array $row): string
    {
        if (isset($row[2])) {
            return $this->paint->colour($row[1], $row[2], $row[3], $row[4]);
        }

        $value = $this->brand;
        foreach (explode('.', $row[1]) as $part) {
            $value = $value[$part] ?? throw new RuntimeException("brand/brand.json has no [{$row[1]}]");
        }

        return strtolower($value);
    }

    /**
     * Two colours the drawings hold apart stay two, or the next brand could not tell them apart: where the brand gives both the same, the later one is the nearest
     * colour that is still free, which no eye tells from it. The first of them are the colours the brand names itself: those are exactly what the brand says.
     *
     * @param  list<string>  $asked
     * @return list<string>
     */
    public static function apart(array $asked, int $named): array
    {
        $taken = [];
        foreach ($asked as $i => $hex) {
            if ($i >= $named && isset($taken[$hex])) {
                $asked[$i] = $hex = self::free($hex, $taken);
            }
            $taken[$hex] = true;
        }

        return $asked;
    }

    /** @param  array<string, true>  $taken */
    private static function free(string $hex, array $taken): string
    {
        [$r, $g, $b] = Paint::rgb($hex);
        for ($far = 1; $far < 12; $far++) {
            $near = [];
            foreach (range(-$far, $far) as $x) {
                foreach (range(-$far, $far) as $y) {
                    foreach (range(-$far, $far) as $z) {
                        $colour = [$r + $x, $g + $y, $b + $z];
                        if (min($colour) >= 0 && max($colour) <= 255 && !isset($taken[Paint::hex($colour)])) {
                            $near[Paint::hex($colour)] = 3 * abs($x) + 6 * abs($y) + abs($z);
                        }
                    }
                }
            }
            if ($near !== []) {
                asort($near);

                return (string) array_key_first($near);
            }
        }

        throw new RuntimeException("No free shade is left beside {$hex}");
    }

    /**
     * The text with every colour of the list written as the one beside it, in the spelling it stands in.
     *
     * @param  array<string, string>|Closure(string, int): (string|null)  $colours
     */
    public static function repaint(string $text, array|Closure $colours): string
    {
        $new = $colours instanceof Closure ? $colours : fn (string $hex): ?string => $colours[$hex] ?? null;
        $isInCapitals = preg_match_all('/(?:#|0x[0-9A-F]{2})\d*[A-F][0-9A-F]*\b/', $text) > preg_match_all('/#\d*[a-f][0-9a-f]*\b/', $text);

        return (string) preg_replace_callback(self::WRITTEN, function (array $found) use ($new, $isInCapitals): string {
            [$whole, $at] = $found[0];
            $m = array_map(fn (array $part): string => (string) $part[0], $found);
            $numbers = ($m['open'] ?? '') !== '' ? [$m['r'], $m['g'], $m['b']] : (($m['named'] ?? '') !== '' ? [$m['nr'], $m['ng'], $m['nb']] : null);
            if ($numbers !== null && max($numbers) > 255) {
                return $whole;
            }

            $spelled = $m['hex'] ?: ($m['drawn'] ?? '') ?: ($m['argb'] ?? '') ?: ($m['bare'] ?? '');
            $colour = $new($numbers === null ? '#' . strtolower($spelled) : Paint::hex(array_map(intval(...), $numbers)), $at);
            if ($colour === null) {
                return $whole;
            }
            if ($numbers !== null) {
                [$r, $g, $b] = Paint::rgb($colour);

                return ($m['open'] ?? '') !== '' ? "{$m['open']}{$r}{$m['s1']}{$g}{$m['s2']}{$b}" : "{$m['named']}{$r}{$m['n1']}{$g}{$m['n2']}{$b}";
            }

            $isCapital = preg_match('/[a-z]/i', $spelled) === 1 ? $spelled === strtoupper($spelled) : $isInCapitals || ($m['bare'] ?? '') !== '';

            return str_replace($spelled, $isCapital ? strtoupper(substr($colour, 1)) : substr($colour, 1), $whole);
        }, $text, flags: PREG_OFFSET_CAPTURE);
    }

    /**
     * @param  list<string>  $patterns  a file, or a folder with /** behind it
     * @return list<string>
     */
    public static function filesOf(string $root, array $patterns): array
    {
        $files = [];
        foreach ($patterns as $pattern) {
            if (!str_ends_with($pattern, '/**')) {
                $files[] = $pattern;
                continue;
            }
            foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root . '/' . substr($pattern, 0, -3), RecursiveDirectoryIterator::SKIP_DOTS)) as $file) {
                if (in_array($file->getExtension(), self::DRAWN, true)) {
                    $files[] = substr($file->getPathname(), strlen($root) + 1);
                }
            }
        }
        sort($files);

        return array_values(array_unique($files));
    }

    /** @param  array<string, mixed>  $palette */
    public static function written(array $palette): string
    {
        $lines = fn (array $rows): string => implode(",\n", array_map(fn (mixed $row): string => '        ' . json_encode($row, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES), $rows));

        return "{\n    \"what_this_is\": " . json_encode($palette['what_this_is'], JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
            . ",\n    \"contract\": " . json_encode($palette['contract'], JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES)
            . ",\n    \"files\": [\n{$lines($palette['files'])}\n    ],\n    \"colours\": [\n{$lines($palette['colours'])}\n    ]\n}\n";
    }

    /** @return array<string, mixed> */
    private function json(string $file): array
    {
        return json_decode((string) file_get_contents("{$this->root}/{$file}"), true, 512, JSON_THROW_ON_ERROR);
    }
}
