<?php

namespace App\Services\Documents;

use App\Services\Notification\LetterBrand;
use App\Services\Theme\AuraIdentity;

/** The logo at the head of a printed document, as the invoice settings of the panel choose it. */
final class PaperLogo
{
    /** As tall as at the head of the site where that is more, so that it never stands under its least width. */
    public const HEIGHT = AuraIdentity::HEAD_HEIGHT > 46 ? AuraIdentity::HEAD_HEIGHT : 46;

    private const OFFICIAL = 'public/assets/aura/mail/logo-on-light.png';

    /** Null where the settings say that documents carry no logo. */
    public static function path(): ?string
    {
        $settings = (array) getWebConfig(name: 'invoice_settings');

        if (isset($settings['invoice_logo_status']) && (int) $settings['invoice_logo_status'] !== 1) {
            return null;
        }

        $chosen = ($settings['invoice_logo_type'] ?? 'default') === 'custom' && isset($settings['image'])
            ? imagePathProcessing(imageData: $settings['image'], path: 'company')
            : null;

        return LetterBrand::firstDrawable(pictures: [$chosen, getWebConfig(name: 'company_web_logo_png'), getWebConfig(name: 'company_web_logo')]) ?? base_path(self::OFFICIAL);
    }
}
