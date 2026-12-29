@php($brandFolder = 'public/assets/aura/brand/')
<span class="lk-logo">
    <img class="lk-logo__light" src="{{ dynamicAsset(path: $brandFolder . 'aura-logo-green.svg') }}" alt="{{ $web_config['company_name'] }}" width="150" height="48" decoding="async">
    <img class="lk-logo__dark" src="{{ dynamicAsset(path: $brandFolder . 'aura-logo-ivory.svg') }}" alt="{{ $web_config['company_name'] }}" width="150" height="48" decoding="async">
</span>
