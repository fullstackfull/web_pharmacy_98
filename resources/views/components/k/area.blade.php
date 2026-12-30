@props(['name', 'script' => false])
{{-- What only the pages of one area wear and do: resources/assets/aura-panels/areas/<name>.scss, and with `script` also <name>.js. It stands first in the content, so the page is never seen without it. --}}
<link rel="stylesheet" href="{{ dynamicAsset(path: 'public/assets/aura-panels/css/areas/' . $name . '.css') }}">
@if ($script)
    @push('script')
        <script src="{{ dynamicAsset(path: 'public/assets/aura-panels/js/areas/' . $name . '.js') }}"></script>
    @endpush
@endif
