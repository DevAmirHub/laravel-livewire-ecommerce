@extends('layouts.app')

@section('title', __('shop.category.products_in', ['name' => $category->name]))

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-6">
        <nav class="text-sm text-gray-500 mb-2">
            <a href="{{ route('categories.index') }}" class="hover:text-blue-600">{{ __('shop.category_page.breadcrumb_categories') }}</a>
            <span class="mx-2">/</span>
            <span class="text-gray-900">{{ $category->name }}</span>
        </nav>
        <h1 class="text-2xl font-bold">{{ $category->name }}</h1>
        @if($category->description)
            <p class="text-gray-600 mt-1">{{ $category->description }}</p>
        @endif
    </div>

    <div class="flex justify-between items-center mb-4">
        <p class="text-gray-500">{{ __('shop.category_list.products_count', ['count' => $products->total()]) }}</p>
        <form method="GET" action="{{ route('categories.products', $category) }}">
            <select name="sort" class="border border-gray-300 rounded-md p-2 text-sm" onchange="this.form.submit()">
                <option value="">{{ __('shop.products_page.sort_by') }}</option>
                <option value="price" {{ request('sort') == 'price' ? 'selected' : '' }}>{{ __('shop.products_page.sort_price_asc') }}</option>
                <option value="-price" {{ request('sort') == '-price' ? 'selected' : '' }}>{{ __('shop.products_page.sort_price_desc') }}</option>
                <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>{{ __('shop.products_page.sort_name_asc') }}</option>
                <option value="-name" {{ request('sort') == '-name' ? 'selected' : '' }}>{{ __('shop.products_page.sort_name_desc') }}</option>
                <option value="-created_at" {{ request('sort') == '-created_at' ? 'selected' : '' }}>{{ __('shop.products_page.sort_latest') }}</option>
            </select>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @if($products->count() > 0)
            @foreach($products as $product)
                <div class="bg-white border border-gray-200 rounded-lg shadow hover:shadow-md transition-shadow">
                    <a href="{{ route('products.show', $product) }}">
                        <img class="rounded-t-lg w-full h-48 object-cover"
                             src="{{ $product->imageUrl ?? asset('images/placeholder.png') }}"
                             alt="{{ $product->name }}" />
                    </a>
                    <div class="px-5 pb-5 pt-3">
                        <a href="{{ route('products.show', $product) }}">
                            <h5 class="text-lg font-semibold text-gray-900 hover:text-blue-600 transition-colors line-clamp-2 mb-2">
                                {{ $product->name }}
                            </h5>
                        </a>
                        <p class="text-sm text-gray-500 mb-3 line-clamp-2">{{ $product->short_description ?? $product->description }}</p>
                        <div class="flex items-center justify-between">
                            <span class="text-2xl font-bold text-gray-900">{{ format_price($product->price) }}</span>
                            <form action="{{ route('cart.add', $product) }}" method="POST">
                                @csrf
                                <button type="submit"
                                        class="text-white bg-blue-700 hover:bg-blue-800 font-medium rounded-lg text-sm px-4 py-2"
                                        {{ $product->inventory_count <= 0 ? 'disabled' : '' }}>
                                    {{ $product->inventory_count <= 0 ? __('shop.product.out_of_stock') : __('shop.product.add_to_cart') }}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            <div class="col-span-3">
                <p class="text-gray-500">{{ __('shop.products_page.no_results') }}</p>
            </div>
        @endif
    </div>

    <div class="mt-6 flex justify-center">
        {{ $products->links() }}
    </div>
</div>
@endsection
