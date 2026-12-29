@extends('layouts.front-end.app')

@section('title', translate('My_Shopping_Cart'))

@push('css_or_js')
    <meta property="og:image" content="{{ dynamicAsset(path: 'public/assets/aura/brand/share-1200x630.png') }}"/>
    <meta property="og:title" content="{{$web_config['company_name']}} "/>
    <meta property="og:url" content="{{url()->current()}}">
    <meta property="og:description" content="{{ $web_config['meta_description'] }}">
    <meta property="twitter:image" content="{{ dynamicAsset(path: 'public/assets/aura/brand/share-1200x630.png') }}"/>
    <meta property="twitter:card" content="summary_large_image"/>
    <meta property="twitter:title" content="{{$web_config['company_name']}}"/>
    <meta property="twitter:url" content="{{url()->current()}}">
    <meta property="twitter:description" content="{{ $web_config['meta_description'] }}">
@endpush

@section('content')
    <x-lk.area name="buying" />
    <div class="container lk-buys" id="cart-summary">
        @include(VIEW_FILE_NAMES['products_cart_details_partials'])
    </div>

    <span id="get-cart-select-cart-items" data-route="{{ route('cart.select-cart-items') }}"></span>
@endsection

@push('script')
    <script>
        cartQuantityInitialize();
    </script>
@endpush
