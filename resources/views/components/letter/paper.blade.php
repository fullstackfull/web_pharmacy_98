{{-- The receipt in the letter: ivory paper with a torn foot. --}}
@use('App\Services\Notification\LetterBrand')
@use('App\Services\Notification\LetterLook')
<table {{ LetterLook::table() }}>
    <tr>
        <td bgcolor="#f8f5fb" {{ LetterLook::of(part: 'paper') }}>{{ $slot }}</td>
    </tr>
    <tr>
        <td height="12" class="lk-mail-torn" style="{{ LetterLook::style(part: 'torn') }}background-image:url('{{ LetterBrand::picture(name: 'edge') }}');">&nbsp;</td>
    </tr>
    <tr>
        <td height="22" {{ LetterLook::of(part: 'after') }}>&nbsp;</td>
    </tr>
</table>
