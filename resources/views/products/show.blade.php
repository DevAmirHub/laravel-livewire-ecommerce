@extends('layouts.app')

@section('title', $product->name)

@php
    $productImage = $product->image_url ?? $product->imageUrl ?? asset('images/placeholder.png');
    $shortText = $product->short_description ?? $product->description;
    $longText = $product->long_description ?? $product->description;
    $inWishlist = auth()->check() && auth()->user()->wishlist()->where('product_id', $product->id)->exists();
    $reviewCount = $product->getTotalReviews();
    $avgRating = $product->getAverageRating();
@endphp

@section('content')
<div class="bg-gray-50 min-h-screen pb-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 lg:py-10">
        {{-- Breadcrumb --}}
        <nav class="text-sm text-gray-500 mb-6" aria-label="Breadcrumb">
            <ol class="flex flex-wrap items-center gap-2">
                <li><a href="{{ route('home') }}" class="hover:text-blue-600 transition-colors">{{ __('shop.category_page.breadcrumb_home') }}</a></li>
                <li class="text-gray-300">/</li>
                <li><a href="{{ route('products.index') }}" class="hover:text-blue-600 transition-colors">{{ __('shop.product_detail.breadcrumb_products') }}</a></li>
                @if($product->category)
                    <li class="text-gray-300">/</li>
                    <li><a href="{{ route('categories.show', $product->category) }}" class="hover:text-blue-600 transition-colors">{{ $product->category->name }}</a></li>
                @endif
                <li class="text-gray-300">/</li>
                <li class="text-gray-900 font-medium truncate max-w-[12rem] sm:max-w-none">{{ $product->name }}</li>
            </ol>
        </nav>

        {{-- Main product block: image | details (RTL: image right) --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-0 lg:gap-0">
                {{-- Gallery --}}
                <div class="product-gallery relative bg-gray-50 border-b lg:border-b-0 lg:border-e border-gray-100 p-6 lg:p-10 flex items-center justify-center min-h-[280px] lg:min-h-[480px]">
                    <div class="relative w-full max-w-md mx-auto aspect-square">
                        <img
                            src="{{ $productImage }}"
                            alt="{{ $product->name }}"
                            class="w-full h-full object-contain rounded-xl"
                            loading="eager"
                        >
                        @if($product->is_featured)
                            <span class="absolute top-3 start-3 px-3 py-1 text-xs font-semibold rounded-full bg-blue-600 text-white shadow">
                                {{ __('shop.home.featured_products') }}
                            </span>
                        @endif
                        @if($product->inventory_count <= 0)
                            <span class="absolute top-3 end-3 px-3 py-1 text-xs font-semibold rounded-full bg-red-500 text-white">
                                {{ __('shop.product_detail.out_of_stock') }}
                            </span>
                        @elseif($product->isLowStock())
                            <span class="absolute top-3 end-3 px-3 py-1 text-xs font-semibold rounded-full bg-orange-500 text-white">
                                {{ __('shop.product_detail.low_stock', ['count' => $product->inventory_count]) }}
                            </span>
                        @endif
                    </div>
                </div>

                {{-- Product info --}}
                <div class="p-6 lg:p-10 flex flex-col">
                    @if($product->category)
                        <a href="{{ route('categories.show', $product->category) }}"
                           class="inline-flex self-start items-center text-sm font-medium text-blue-600 hover:text-blue-700 mb-3">
                            {{ $product->category->name }}
                        </a>
                    @endif

                    <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 leading-snug">
                        {{ $product->name }}
                    </h1>

                    @if($reviewCount > 0)
                        <div class="flex items-center gap-2 mt-4">
                            <div class="flex text-amber-400" aria-hidden="true">
                                @for($i = 1; $i <= 5; $i++)
                                    <svg class="w-5 h-5 {{ $i <= round($avgRating) ? 'fill-current' : 'text-gray-200' }}" viewBox="0 0 24 24">
                                        <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>
                                    </svg>
                                @endfor
                            </div>
                            <span class="text-sm text-gray-500">{{ __('shop.product_detail.reviews', ['count' => $reviewCount]) }}</span>
                        </div>
                    @endif

                    @if($shortText)
                        <p class="text-gray-600 mt-4 leading-relaxed line-clamp-3 lg:line-clamp-none">
                            {{ $shortText }}
                        </p>
                    @endif

                    {{-- Price & purchase --}}
                    <div class="mt-6 pt-6 border-t border-gray-100">
                        @if($product->isFree())
                            <p class="text-3xl font-bold text-green-600">{{ __('shop.product_detail.free') }}</p>
                            <a href="{{ route('download.generate-link', $product->id) }}" class="btn btn-primary btn-lg w-full sm:w-auto mt-4">
                                {{ __('shop.product_detail.download_now') }}
                            </a>
                        @elseif($product->isDonationBased())
                            <form action="{{ route('cart.add', $product) }}" method="POST" class="space-y-4 max-w-sm">
                                @csrf
                                <label for="donation_amount" class="block text-sm font-medium text-gray-700">
                                    مبلغ حمایت (پیشنهادی: {{ format_price($product->suggested_price) }})
                                </label>
                                <input type="number"
                                       name="price"
                                       id="donation_amount"
                                       class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                       value="{{ $product->suggested_price }}"
                                       min="{{ $product->minimum_price }}"
                                       step="0.01">
                                <button type="submit" class="btn btn-primary btn-lg w-full">{{ __('shop.product.add_to_cart') }}</button>
                            </form>
                        @else
                            <p class="text-3xl sm:text-4xl font-bold text-gray-900">{{ format_price($product->price) }}</p>

                            @if($product->inventory_count > 0)
                                <form action="{{ route('cart.add', $product) }}" method="POST" class="mt-6 space-y-4">
                                    @csrf
                                    <div class="flex flex-wrap items-center gap-4">
                                        <label for="quantity" class="text-sm font-medium text-gray-700">{{ __('shop.product_detail.quantity') }}</label>
                                        <div class="product-qty flex items-center rounded-lg border border-gray-300 overflow-hidden">
                                            <button type="button" class="qty-btn px-3 py-2 text-gray-600 hover:bg-gray-50" data-qty="-1" aria-label="-">−</button>
                                            <input type="number"
                                                   name="quantity"
                                                   id="quantity"
                                                   class="w-16 text-center border-0 border-x border-gray-300 py-2 focus:ring-0 focus:outline-none"
                                                   value="1"
                                                   min="1"
                                                   max="{{ $product->inventory_count }}">
                                            <button type="button" class="qty-btn px-3 py-2 text-gray-600 hover:bg-gray-50" data-qty="1" aria-label="+">+</button>
                                        </div>
                                        <span class="text-sm text-green-600 font-medium flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                            {{ __('shop.product_detail.in_stock') }}
                                        </span>
                                    </div>
                                    <button type="submit" class="btn btn-primary btn-lg w-full sm:max-w-xs">
                                        <svg class="w-5 h-5 ms-2 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13l2.5 5m0 0h8"/></svg>
                                        {{ __('shop.product.add_to_cart') }}
                                    </button>
                                </form>
                            @else
                                <p class="mt-4 text-lg font-semibold text-red-600">{{ __('shop.product_detail.out_of_stock') }}</p>
                                <button type="button" disabled class="btn btn-secondary btn-lg w-full sm:max-w-xs mt-4 opacity-60 cursor-not-allowed">
                                    {{ __('shop.product.out_of_stock') }}
                                </button>
                            @endif
                        @endif
                    </div>

                    {{-- Meta row --}}
                    <dl class="mt-6 grid grid-cols-2 gap-4 text-sm">
                        @if($product->category)
                            <div>
                                <dt class="text-gray-500">{{ __('shop.product_detail.category') }}</dt>
                                <dd class="font-medium text-gray-900 mt-0.5">
                                    <a href="{{ route('categories.show', $product->category) }}" class="hover:text-blue-600">{{ $product->category->name }}</a>
                                </dd>
                            </div>
                        @endif
                        <div>
                            <dt class="text-gray-500">{{ __('shop.product_detail.inventory') }}</dt>
                            <dd class="font-medium text-gray-900 mt-0.5">{{ $product->inventory_count }}</dd>
                        </div>
                    </dl>

                    {{-- Trust badges --}}
                    <ul class="mt-6 flex flex-wrap gap-4 text-xs text-gray-500">
                        <li class="flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            {{ __('shop.product_detail.trust_shipping') }}
                        </li>
                        <li class="flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-blue-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            {{ __('shop.product_detail.trust_secure') }}
                        </li>
                        <li class="flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-purple-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            {{ __('shop.product_detail.trust_return') }}
                        </li>
                    </ul>

                    {{-- Wishlist --}}
                    @auth
                        @if(Route::has('wishlist.add') && Route::has('wishlist.remove'))
                            <div class="mt-6 pt-6 border-t border-gray-100">
                                @if($inWishlist)
                                    <form action="{{ route('wishlist.remove', $product) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center gap-2 text-sm font-medium text-red-600 hover:text-red-700">
                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                                            {{ __('shop.product_detail.remove_wishlist') }}
                                        </button>
                                    </form>
                                @else
                                    <form action="{{ route('wishlist.add', $product) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="inline-flex items-center gap-2 text-sm font-medium text-gray-700 hover:text-blue-600">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                                            {{ __('shop.product_detail.add_wishlist') }}
                                        </button>
                                    </form>
                                @endif
                            </div>
                        @endif
                    @endauth
                </div>
            </div>
        </div>

        {{-- Full description --}}
        @if($longText)
            <section class="mt-8 bg-white rounded-2xl border border-gray-100 shadow-sm p-6 lg:p-10">
                <h2 class="text-xl font-bold text-gray-900 mb-4">{{ __('shop.product_detail.description_full') }}</h2>
                <div class="product-prose text-gray-600 leading-relaxed whitespace-pre-line">
                    {{ $longText }}
                </div>
            </section>
        @endif

        {{-- Recommendations --}}
        @if(isset($recommendations) && count($recommendations) > 0)
            <section class="mt-10">
                <h2 class="text-xl font-bold text-gray-900 mb-6">{{ __('shop.product_detail.recommended') }}</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($recommendations as $recommendedProduct)
                        <article class="product-card group bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
                            <a href="{{ route('products.show', $recommendedProduct) }}" class="block aspect-[4/3] bg-gray-50 overflow-hidden">
                                <img src="{{ $recommendedProduct->image_url ?? $recommendedProduct->imageUrl ?? asset('images/placeholder.png') }}"
                                     alt="{{ $recommendedProduct->name }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                                     loading="lazy">
                            </a>
                            <div class="p-4">
                                <a href="{{ route('products.show', $recommendedProduct) }}" class="font-semibold text-gray-900 hover:text-blue-600 line-clamp-2">
                                    {{ $recommendedProduct->name }}
                                </a>
                                <p class="text-lg font-bold text-gray-900 mt-2">{{ format_price($recommendedProduct->price) }}</p>
                                <a href="{{ route('products.show', $recommendedProduct) }}" class="btn btn-secondary btn-sm mt-3 w-full">
                                    {{ __('shop.product_detail.view_product') }}
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

        <div class="mt-8">
            <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-blue-600 hover:text-blue-700">
                <svg class="w-4 h-4 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                {{ __('shop.product_detail.back') }}
            </a>
        </div>
    </div>
</div>

@auth
    @if($product->downloadable && $product->downloadable->isDownloadable())
        @php
            $canDownload = auth()->user()->orders()
                ->whereHas('items', fn ($q) => $q->where('product_id', $product->id))
                ->where('status', 'completed')
                ->exists();
        @endphp
        @if($canDownload)
            <div class="max-w-7xl mx-auto px-4 pb-8">
                <a href="{{ route('download.generate-link', $product->id) }}" class="btn btn-success">{{ __('shop.product_detail.download') }}</a>
            </div>
        @endif
    @endif
@endauth

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.qty-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var input = document.getElementById('quantity');
            if (!input) return;
            var step = parseInt(this.getAttribute('data-qty'), 10);
            var min = parseInt(input.min, 10) || 1;
            var max = parseInt(input.max, 10) || 9999;
            var val = parseInt(input.value, 10) || 1;
            input.value = Math.min(max, Math.max(min, val + step));
        });
    });
});
</script>
@endpush

<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org/',
    '@type' => 'Product',
    'name' => $product->name,
    'description' => $product->description,
    'image' => $productImage,
    'sku' => $product->id,
    'brand' => ['@type' => 'Brand', 'name' => config('app.name')],
    'offers' => [
        '@type' => 'Offer',
        'url' => route('products.show', $product),
        'priceCurrency' => 'IRR',
        'price' => $product->price,
        'availability' => $product->inventory_count > 0 ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
    ],
], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT) !!}
</script>
@endsection

@section('meta')
    <meta name="description" content="{{ $product->meta_description ?? Str::limit($shortText, 160) }}">
    <meta name="keywords" content="{{ $product->meta_keywords }}">
    <meta property="og:title" content="{{ $product->meta_title ?? $product->name }}">
    <meta property="og:description" content="{{ $product->meta_description ?? Str::limit($shortText, 160) }}">
    <meta property="og:image" content="{{ $productImage }}">
    <meta property="og:url" content="{{ route('products.show', $product) }}">
    <meta name="twitter:card" content="summary_large_image">
@endsection
