{{-- The sheet of a letter with the mark of the shop on its lamp. The panel shows the same sheet beside the words that are written into it. --}}
@use('App\Services\Notification\LetterBrand')
@use('App\Services\Notification\LetterLook')
@props(['logo' => null])
<table {{ LetterLook::table(part: 'page', also: 'lk-mail') }} bgcolor="#ede9f9" dir="{{ LetterLook::direction() }}">
    <tr>
        <td align="center" {{ LetterLook::of(part: 'around') }}>
            <!--[if mso]><table role="presentation" width="600" align="center" cellpadding="0" cellspacing="0"><tr><td><![endif]-->
            <table {{ LetterLook::table(part: 'sheet') }} align="center" bgcolor="#fffefe">
                <tr>
                    <td align="center" valign="top" bgcolor="#281d47" {{ LetterLook::of(part: 'lamp') }}>
                        <table role="presentation" align="center" border="0" cellpadding="0" cellspacing="0">
                            <tr>
                                <td align="center" bgcolor="#f5f5fb" {{ LetterLook::of(part: 'mark') }}>
                                    <img id="view-mail-logo" src="{{ $logo ?? LetterBrand::logo() }}" height="{{ LetterBrand::LOGO_HEIGHT }}" alt="{{ getWebConfig(name: 'company_name') }}" style="display:block;width:auto;height:auto;max-width:220px;max-height:{{ LetterBrand::LOGO_HEIGHT }}px;border:0;">
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td style="padding:0;">{{ $slot }}</td>
                </tr>
            </table>
            <!--[if mso]></td></tr></table><![endif]-->
        </td>
    </tr>
</table>
