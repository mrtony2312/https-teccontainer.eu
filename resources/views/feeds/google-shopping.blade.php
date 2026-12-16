<?xml version="1.0" encoding="UTF-8"?>
<rss version="2.0" xmlns:g="http://base.google.com/ns/1.0">
<channel>
    <title>{{ config('app.name') }} ({{ $locale }})</title>
    <link>{{ url('/'.$locale) }}</link>
    <description>{{ config('app.name') }} — {{ $locale }}</description>
@foreach ($items as $item)
    <item>
        <g:id>{{ $item['id'] }}</g:id>
        <title>{{ $item['title'] }}</title>
        <description>{{ $item['description'] }}</description>
        <link>{{ $item['link'] }}</link>
        <g:image_link>{{ $item['image_link'] }}</g:image_link>
        @foreach ($item['additional_image_links'] as $image)
        <g:additional_image_link>{{ $image }}</g:additional_image_link>
        @endforeach
        <g:availability>{{ $item['availability'] }}</g:availability>
        <g:condition>{{ $item['condition'] }}</g:condition>
        <g:price>{{ $item['price'] }}</g:price>
        @if ($item['sale_price'])
        <g:sale_price>{{ $item['sale_price'] }}</g:sale_price>
        @endif
        @if ($item['brand'])
        <g:brand>{{ $item['brand'] }}</g:brand>
        @endif
        @if ($item['mpn'])
        <g:mpn>{{ $item['mpn'] }}</g:mpn>
        @endif
        @if ($item['gtin'])
        <g:gtin>{{ $item['gtin'] }}</g:gtin>
        @endif
        @if ($item['identifier_exists'] === 'no')
        <g:identifier_exists>no</g:identifier_exists>
        @endif
        @if ($item['product_type'])
        <g:product_type>{{ $item['product_type'] }}</g:product_type>
        @endif
        @if ($item['google_product_category'])
        <g:google_product_category>{{ $item['google_product_category'] }}</g:google_product_category>
        @endif
        @if ($item['unit_pricing_measure'])
        <g:unit_pricing_measure>{{ $item['unit_pricing_measure'] }}</g:unit_pricing_measure>
        <g:unit_pricing_base_measure>1sqm</g:unit_pricing_base_measure>
        @endif
        @foreach (\App\Support\GoogleShoppingFeed::SHIPPING_COUNTRIES as $country)
        @php($days = \App\Support\GoogleShoppingFeed::deliveryDays($country))
        <g:shipping>
            <g:country>{{ $country }}</g:country>
            <g:service>Standard</g:service>
            <g:price>{{ \App\Support\GoogleShoppingFeed::shippingPriceLabel($country, (float) $item['price_amount']) }}</g:price>
            <g:min_handling_time>{{ $days['handling'][0] }}</g:min_handling_time>
            <g:max_handling_time>{{ $days['handling'][1] }}</g:max_handling_time>
            <g:min_transit_time>{{ $days['transit'][0] }}</g:min_transit_time>
            <g:max_transit_time>{{ $days['transit'][1] }}</g:max_transit_time>
        </g:shipping>
        @endforeach
    </item>
@endforeach
</channel>
</rss>
