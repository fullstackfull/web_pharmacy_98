{{-- The account of the shop as the card one keeps of it. $vendor; $isWrittenBeside: it follows the fields next to it. --}}
@php
    $said = fn (string $field): string => (string) ($vendor->{$field} ?? '');
    $follows = fn (string $field): string => ($isWrittenBeside ?? false) ? 'data-k-mirror=' . $field : '';
@endphp
<div class="k-paycard is-first k-night k-bankcard">
    <p class="k-paycard__kind"><x-k.icon name="bank" :size="21" /><span dir="auto" {{ $follows('bank_name') }}>{{ $said('bank_name') ?: translate('bank_Name') }}</span></p>
    <p class="k-paycard__number"><span>{{ translate('account_Number') }}</span><bdi {{ $follows('account_no') }}>{{ $said('account_no') ?: '0000 0000 0000' }}</bdi></p>
    <dl class="k-paycard__more">
        <div><dt>{{ translate('holder_name') }}</dt><dd><bdi {{ $follows('holder_name') }}>{{ $said('holder_name') ?: translate('not_written_yet') }}</bdi></dd></div>
        <div><dt>{{ translate('branch_Name') }}</dt><dd><bdi {{ $follows('branch') }}>{{ $said('branch') ?: translate('not_written_yet') }}</bdi></dd></div>
    </dl>
    <svg class="k-paycard__chip" viewBox="0 0 46 36" width="46" height="36" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="M9 2h28a7 7 0 0 1 7 7v18a7 7 0 0 1-7 7H9a7 7 0 0 1-7-7V9a7 7 0 0 1 7-7zM2 13h12v10H2M44 13H32v10h12M14 2v32M32 2v32"/></svg>
</div>
