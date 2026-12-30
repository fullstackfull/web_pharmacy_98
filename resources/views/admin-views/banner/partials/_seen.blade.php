{{-- The banner in the page it is made for, and on a phone. It follows every answer of the form beside it. --}}
<x-k.look class="k-hanging" data-k-hanging :title="translate('how_it_hangs_in_the_shop')">
    <div class="k-window">
        <div class="k-window__bar"><img src="{{ getStorageImages(path: getWebConfig(name: 'company_fav_icon'), type: 'own-icon') }}" alt="" width="18" height="18"><span class="k-window__address">{{ request()->getHost() }}</span></div>
        @include('admin-views.banner.partials._plan', ['as' => 'seen', 'picture' => $picture])
    </div>
    <div class="k-hanging__phone">
        <div class="k-phone"><div class="k-phone__screen">
            <span class="k-hanging__small"><img data-k-phone-picture src="{{ $phonePicture ?? '' }}" alt="" @if (empty($phonePicture)) hidden @endif></span>
            <i class="k-plan__arches" aria-hidden="true"><b></b><b></b><b></b></i>
            <i class="k-plan__goods" aria-hidden="true"><b></b><b></b></i>
        </div></div>
        <p class="k-look__note" data-k-place-said data-k-says="{{ json_encode(collect(array_keys($bannerTypes))->mapWithKeys(fn ($place) => [$place => app(\App\Services\BannerService::class)->getPlacementTag($place)])) }}"></p>
    </div>
</x-k.look>
