@use('App\Services\Address\AddressCountry')
@use('App\Services\Address\AddressSnapshotLines')
@use('App\Services\Documents\PaperLogo')
<!DOCTYPE html>
<html dir="{{ isReadFromTheRight() ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <title>{{ translate('print_labels') }}</title>
    <style>
        body { font-family: {{ \App\Services\Theme\AuraIdentity::ARABIC_ID }}, sans-serif; font-size: 11pt; color: #000; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 1mm 0; vertical-align: top; }
        .rule { border-top: 0.4mm solid #000; padding-top: 2.5mm; }
        .small { font-size: 8.5pt; }
        .strong { font-weight: bold; font-size: 13pt; }
        .center { text-align: center; }
        .mark { padding-bottom: 2.5mm; }
        .beside { width: 1mm; padding-{{ isReadFromTheRight() ? 'right' : 'left' }}: 4mm; }
        .collect { border: 0.6mm solid #000; padding: 2.5mm; text-align: center; font-size: 13pt; font-weight: bold; }
    </style>
</head>
<body>
@foreach ($orders as $order)
    @php($address = $order->shippingAddressSnapshot() ?? $order->shippingAddress?->toArray() ?? [])
    @php($place = AddressSnapshotLines::location($address))
    @php($sender = $order->seller_is === 'admin' ? getInHouseShopConfig() : $order->seller?->shop)
    @php($isCollected = $order->payment_method === 'cash_on_delivery' && $order->payment_status !== 'paid')
    @php($logo = PaperLogo::path())
    @php($isLogoBeside = $logo !== null && PaperLogo::isTall(logo: $logo))
    @if (!$loop->first)
        <pagebreak />
    @endif
    @if ($logo)
        @unless ($isLogoBeside)<div class="center mark"><img src="{{ $logo }}" height="{{ PaperLogo::heightOf(logo: $logo) }}" alt=""></div>@endunless
    @else
        <div class="center strong">{{ getWebConfig(name: 'company_name') }}</div>
    @endif
    <table>
        <tr>
            <td @class(['rule' => !$isLogoBeside])>
                <div class="small">{{ translate('from') }}</div>
                <div><b>{{ $sender?->name }}</b></div>
                <div class="small">{{ $sender?->address }}</div>
                <div class="small"><bdo dir="ltr">{{ $sender?->contact }}</bdo></div>
            </td>
            @if ($isLogoBeside)
                <td class="mark beside"><img src="{{ $logo }}" height="{{ PaperLogo::heightOf(logo: $logo) }}" alt=""></td>
            @endif
        </tr>
    </table>
    <table>
        <tr>
            <td class="rule">
                <div class="small">{{ translate('to') }}</div>
                <div class="strong">{{ $address['contact_person_name'] ?? '' }}</div>
                <div><bdo dir="ltr">{{ $address['phone'] ?? '' }}</bdo></div>
                <div>{{ $address['address'] ?? '' }}</div>
                @foreach ($place as $line)
                    <div class="small">{{ translate($line['label']) }}: <b>{{ $line['value'] }}</b></div>
                @endforeach
                <div class="small">{{ AddressCountry::readable(country: $address['country'] ?? null) }}</div>
            </td>
        </tr>
        <tr>
            <td class="rule center">
                <barcode code="{{ $order->id }}" type="C128A" size="1.4" height="1" />
                <div class="strong">#{{ $order->id }}</div>
                <div class="small">{{ dateForItsReaders($order->created_at, 'j M Y') }}{{ translate('list_comma') }}{{ translate('items') }}: {{ $order->orderDetails->sum('qty') }}</div>
            </td>
        </tr>
    </table>
    <table>
        <tr>
            <td class="collect">
                @if ($isCollected)
                    {{ translate('cash_on_delivery') }}: <bdo dir="ltr">{{ orderMoney(order: $order, amount: $order->order_amount) }}</bdo>
                @else
                    {{ $order->payment_status === 'paid' ? translate('paid') : translate('unpaid') }}
                @endif
            </td>
        </tr>
    </table>
@endforeach
</body>
</html>
