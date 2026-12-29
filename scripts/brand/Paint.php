<?php

/**
 * Turns a colour of the drawings into the colour this brand has there.
 *
 * A drawing does not say "brown" or "violet": it says which family a colour belongs to (the leaf the shop is built of, the sand that is lit on it, the bloom of
 * an offer, the red of a loss), how light it is, how strong beside its family, and how far it leans from it. `brand/brand.json` says what each family is made of
 * here: a short row of the brand's own colours, dark to light. What comes out is as light as the drawing asked, so a text that could be read is read as well
 * whatever the brand is; and where a colour of the family's own row stands within a hair of it, it is that colour.
 */
final class Paint
{
    /** How near a colour comes to one of the brand's own before it becomes it, and how much its contrast may move by that. */
    private const NEAR = 0.032;

    private const SAME_CONTRAST = 0.055;

    /** @var array<string, array{0: list<array{0: float, 1: float, 2: float}>, 1: float}> family => its row as [root of the light, a, b], and its strength */
    private array $rows = [];

    /** @var array<string, array<string, array{0: float, 1: array{0: float, 1: float, 2: float}}>> family => its own colours: hex => [light, lab] */
    private array $own = [];

    /** @param  array<string, array{row: list<string>, strength?: float}>  $families */
    public function __construct(array $families)
    {
        foreach ($families as $name => $family) {
            $row = [];
            foreach ($family['row'] as $hex) {
                $rgb = self::rgb($hex);
                [$l, $a, $b] = self::lab($rgb);
                $row[] = [self::light($rgb) ** (1 / 3), $a, $b];
                $this->own[$name][strtolower($hex)] = [self::light($rgb), [$l, $a, $b]];
            }
            usort($row, fn (array $x, array $y): int => $x[0] <=> $y[0]);
            $this->rows[$name] = [$row, (float) ($family['strength'] ?? 1.0)];
        }
    }

    /**
     * @param  float  $light  how light the colour is, as the contrast of texts measures it (0 black, 1 white)
     * @param  float  $strong  how strong it is beside its family, 1 for as strong as the family itself
     * @param  float  $lean  how many degrees it leans away from its family
     */
    public function colour(string $family, float $light, float $strong, float $lean = 0.0): string
    {
        [$row, $strength] = $this->rows[$family] ?? throw new InvalidArgumentException("brand/brand.json has no family [{$family}]");
        [$a, $b] = self::at($row, $light ** (1 / 3));
        $rgb = self::ofLight($light, hypot($a, $b) * $strong * $strength, atan2($b, $a) + deg2rad($lean));
        $lab = self::lab($rgb);

        foreach ($this->own[$family] as $hex => [$ownLight, $ownLab]) {
            $distance = sqrt(($lab[0] - $ownLab[0]) ** 2 + ($lab[1] - $ownLab[1]) ** 2 + ($lab[2] - $ownLab[2]) ** 2);
            if ($distance < self::NEAR && abs(log(($ownLight + 0.05) / ($light + 0.05))) < self::SAME_CONTRAST) {
                return $hex;
            }
        }

        return self::hex($rgb);
    }

    /**
     * The point of a row at a lightness: between two of its colours, and beyond its ends the end itself, fading into black or white.
     *
     * @param  list<array{0: float, 1: float, 2: float}>  $row
     * @return array{0: float, 1: float}
     */
    private static function at(array $row, float $root): array
    {
        if ($root <= $row[0][0]) {
            $share = $row[0][0] > 0 ? $root / $row[0][0] : 0.0;

            return [$row[0][1] * $share, $row[0][2] * $share];
        }
        for ($i = 1; $i < count($row); $i++) {
            if ($root <= $row[$i][0]) {
                $share = ($root - $row[$i - 1][0]) / max(1e-9, $row[$i][0] - $row[$i - 1][0]);

                return [$row[$i - 1][1] + ($row[$i][1] - $row[$i - 1][1]) * $share, $row[$i - 1][2] + ($row[$i][2] - $row[$i - 1][2]) * $share];
            }
        }
        $last = $row[count($row) - 1];
        $share = $last[0] < 1 ? max(0.0, (1 - $root) / (1 - $last[0])) : 1.0;

        return [$last[1] * $share, $last[2] * $share];
    }

    /**
     * The colour of a hue and a strength that is exactly this light; weaker where a screen cannot show it so strong.
     *
     * @return array{0: int, 1: int, 2: int}
     */
    private static function ofLight(float $light, float $chroma, float $hue): array
    {
        $linear = [0.0, 0.0, 0.0];
        for ($try = 0; $try < 60; $try++, $chroma *= 0.94) {
            $low = 0.0;
            $high = 1.0;
            for ($step = 0; $step < 26; $step++) {
                $middle = ($low + $high) / 2;
                $linear = self::linear($middle, $chroma * cos($hue), $chroma * sin($hue));
                (0.2126 * $linear[0] + 0.7152 * $linear[1] + 0.0722 * $linear[2]) < $light ? $low = $middle : $high = $middle;
            }
            $linear = self::linear($high, $chroma * cos($hue), $chroma * sin($hue));
            if (min($linear) >= -0.0008 && max($linear) <= 1.0008) {
                break;
            }
        }

        return array_map(function (float $value): int {
            $value = min(1.0, max(0.0, $value));

            return (int) round(255 * ($value <= 0.0031308 ? 12.92 * $value : 1.055 * $value ** (1 / 2.4) - 0.055));
        }, $linear);
    }

    /** @return array{0: float, 1: float, 2: float} */
    private static function linear(float $l, float $a, float $b): array
    {
        $x = ($l + 0.3963377774 * $a + 0.2158037573 * $b) ** 3;
        $y = ($l - 0.1055613458 * $a - 0.0638541728 * $b) ** 3;
        $z = ($l - 0.0894841775 * $a - 1.2914855480 * $b) ** 3;

        return [4.0767416621 * $x - 3.3077115913 * $y + 0.2309699292 * $z, -1.2684380046 * $x + 2.6097574011 * $y - 0.3413193965 * $z, -0.0041960863 * $x - 0.7034186147 * $y + 1.7076147010 * $z];
    }

    /**
     * @param  array{0: int, 1: int, 2: int}  $rgb
     * @return array{0: float, 1: float, 2: float}
     */
    public static function lab(array $rgb): array
    {
        [$r, $g, $b] = array_map(self::unbent(...), $rgb);
        $x = (0.4122214708 * $r + 0.5363325363 * $g + 0.0514459929 * $b) ** (1 / 3);
        $y = (0.2119034982 * $r + 0.6806995451 * $g + 0.1073969566 * $b) ** (1 / 3);
        $z = (0.0883024619 * $r + 0.2817188376 * $g + 0.6299787005 * $b) ** (1 / 3);

        return [0.2104542553 * $x + 0.7936177850 * $y - 0.0040720468 * $z, 1.9779984951 * $x - 2.4285922050 * $y + 0.4505937099 * $z, 0.0259040371 * $x + 0.7827717662 * $y - 0.8086757660 * $z];
    }

    /** @param  array{0: int, 1: int, 2: int}  $rgb */
    public static function light(array $rgb): float
    {
        [$r, $g, $b] = array_map(self::unbent(...), $rgb);

        return 0.2126 * $r + 0.7152 * $g + 0.0722 * $b;
    }

    /** How well one colour is read on the other: 4.5 is the least for a text, 3 for a mark. */
    public static function contrast(string $one, string $other): float
    {
        [$x, $y] = [self::light(self::rgb($one)) + 0.05, self::light(self::rgb($other)) + 0.05];

        return max($x, $y) / min($x, $y);
    }

    private static function unbent(int $value): float
    {
        $value /= 255;

        return $value <= 0.04045 ? $value / 12.92 : (($value + 0.055) / 1.055) ** 2.4;
    }

    /** @return array{0: int, 1: int, 2: int} */
    public static function rgb(string $hex): array
    {
        $hex = ltrim($hex, '#');
        $hex = strlen($hex) === 3 ? $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2] : $hex;

        return [hexdec(substr($hex, 0, 2)), hexdec(substr($hex, 2, 2)), hexdec(substr($hex, 4, 2))];
    }

    /** @param  array{0: int, 1: int, 2: int}  $rgb */
    public static function hex(array $rgb): string
    {
        return sprintf('#%02x%02x%02x', ...$rgb);
    }
}
