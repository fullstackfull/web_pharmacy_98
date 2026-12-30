<?php

namespace App\Services\Theme;

use App\Services\Theme\Studio\PictureTones;

/**
 * How tall the marks of the shop stand where no sheet of the look knows their shape: in a letter and on a paper. The brand says how narrow they may be, and a picture the owner
 * uploaded has a shape of its own.
 *
 * A place says how tall it draws a logo. It is drawn taller where it would be narrower than the brand allows, though never taller than the drawn logo has to be for it, and lower
 * where it would be wider than the place.
 */
final class LogoSize
{
    private const POINTS_OF_A_MILLIMETRE = 96 / 25.4;

    public static function onAScreen(string $logo, int $height, int $widest = PHP_INT_MAX): int
    {
        return self::heightOf(logo: $logo, height: $height, narrowest: AuraIdentity::LOGO_AT_LEAST, widest: $widest);
    }

    public static function inPrint(string $logo, int $height, int $widest = PHP_INT_MAX): int
    {
        return self::heightOf(logo: $logo, height: $height, narrowest: AuraIdentity::LOGO_IN_PRINT_AT_LEAST * self::POINTS_OF_A_MILLIMETRE, widest: $widest);
    }

    public static function ofTheSign(int $height): int
    {
        return max($height, (int) ceil(AuraIdentity::SIGN_AT_LEAST / AuraIdentity::SIGN_SHAPE));
    }

    /** Whether a logo is as wide as the brand asks in a place that cannot grow, such as a phone or a window drawn in small. The name of the shop is written there where it is not. */
    public static function hasRoom(string $logo, int $height, int $widest): bool
    {
        $shape = self::shapeOf(logo: $logo);

        return $shape === null || min($height, $widest / $shape) >= AuraIdentity::LOGO_AT_LEAST / max($shape, AuraIdentity::LOGO_SHAPE);
    }

    private static function heightOf(string $logo, int $height, float $narrowest, int $widest): int
    {
        $shape = self::shapeOf(logo: $logo);

        return $shape === null ? $height : (int) min(max($height, ceil($narrowest / max($shape, AuraIdentity::LOGO_SHAPE))), floor($widest / $shape));
    }

    /** Null for a picture that lies on another computer, which nobody waits for, and for a drawing of the owner's, which names no size. */
    private static function shapeOf(string $logo): ?float
    {
        if (str_contains($logo, '/aura/brand/aura-logo-on-')) {
            return AuraIdentity::LOGO_SHAPE;
        }
        $file = PictureTones::fileOf(address: $logo);
        $size = $file !== null && is_file($file) ? @getimagesize($file) : false;

        return $size === false || $size[0] < 1 || $size[1] < 1 ? null : $size[0] / $size[1];
    }
}
