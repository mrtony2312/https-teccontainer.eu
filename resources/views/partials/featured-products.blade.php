<div class="wd-products-element">
    @if (($title ?? __('Nuestros productos destacados')) !== '')
        <h2 class="mm-section-title">{{ $title ?? __('Nuestros productos destacados') }}</h2>
    @endif
    <div class="products wd-products pagination-links grid-columns-6 elements-grid grid-masonry wd-grid-f-col wd-loop-builder-off wd-stretch-cont-lg wd-products-with-bg"
        style="--wd-col-lg:6;--wd-col-md:4;--wd-col-sm:2;--wd-gap-lg:20px;--wd-gap-sm:10px;">
        @foreach ($products as $product)
            @include('partials.product-card', ['product' => $product])
        @endforeach
    </div>
</div>
