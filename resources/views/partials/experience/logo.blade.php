{{-- The logo of the site, for a light ground and for a dark one: drawn with the look, or the pictures of the owner. $isForAPhone: the short one, for the head of a phone. --}}
@php($uploadedLogos = app(\App\Services\Theme\UploadedLogos::class))
@if ($uploadedLogos->areWorn())
    @php($pictures = $uploadedLogos->pictures(webConfig: $web_config, isForAPhone: $isForAPhone ?? false))
    <span class="lk-logo is-uploaded{{ ($isForAPhone ?? false) ? ' is-for-a-phone' : '' }}">
        <img class="lk-logo__light" src="{{ $pictures['light'] }}" alt="{{ $web_config['company_name'] }}" decoding="async">
        <img class="lk-logo__dark" src="{{ $pictures['dark'] }}" alt="{{ $web_config['company_name'] }}" decoding="async">
    </span>
@else
    @php($brandFolder = 'public/assets/aura/brand/')
    @php($logoWidth = (int) round(48 * \App\Services\Theme\AuraIdentity::LOGO_SHAPE))
    <span class="lk-logo">
        <img class="lk-logo__light" src="{{ dynamicAsset(path: $brandFolder . 'aura-logo-on-light.svg') }}" alt="{{ $web_config['company_name'] }}" width="{{ $logoWidth }}" height="48" decoding="async">
        <img class="lk-logo__dark" src="{{ dynamicAsset(path: $brandFolder . 'aura-logo-on-dark.svg') }}" alt="{{ $web_config['company_name'] }}" width="{{ $logoWidth }}" height="48" decoding="async">
    </span>
@endif
