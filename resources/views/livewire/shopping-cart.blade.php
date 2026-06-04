<div class="shopping-cart container mx-auto px-4 py-8">
    <h2 class="text-2xl font-bold mb-4">{{ __('shop.cart.title') }}</h2>
    @if (session()->has('error'))
        <div class="alert alert-danger mb-4">{{ session('error') }}</div>
    @endif
    @if (session()->has('success'))
        <div class="alert alert-success mb-4">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger mb-4">
            <ul class="list-disc pe-4">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(count($items) > 0)
        <div class="overflow-x-auto bg-white rounded-lg shadow mb-6">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-start text-sm font-medium text-gray-700">{{ __('shop.cart.product') }}</th>
                        <th class="px-4 py-3 text-start text-sm font-medium text-gray-700">{{ __('shop.cart.price') }}</th>
                        <th class="px-4 py-3 text-start text-sm font-medium text-gray-700">{{ __('shop.cart.quantity') }}</th>
                        <th class="px-4 py-3 text-start text-sm font-medium text-gray-700">{{ __('shop.cart.total') }}</th>
                        <th class="px-4 py-3 text-start text-sm font-medium text-gray-700">{{ __('shop.cart.action') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($items as $id => $item)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    @if(isset($item['image']))
                                        <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="w-12 h-12 object-cover rounded">
                                    @endif
                                    <div>
                                        <h6 class="font-medium">{{ $item['name'] }}</h6>
                                        @if($item['is_downloadable'] ?? false)
                                            <span class="text-xs text-blue-600">{{ __('shop.cart.digital') }}</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3">{{ format_price($item['price']) }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-1">
                                    <button type="button" class="btn btn-secondary btn-sm" wire:click="updateQuantity('{{ $id }}', {{ max(1, $item['quantity'] - 1) }})">-</button>
                                    <input type="number" class="w-16 text-center border rounded" wire:model.lazy="items.{{ $id }}.quantity" wire:change="updateQuantity('{{ $id }}', $event.target.value)" min="1">
                                    <button type="button" class="btn btn-secondary btn-sm" wire:click="updateQuantity('{{ $id }}', {{ $item['quantity'] + 1 }})">+</button>
                                </div>
                            </td>
                            <td class="px-4 py-3">{{ format_price($item['price'] * $item['quantity']) }}</td>
                            <td class="px-4 py-3">
                                <button type="button" class="btn btn-sm text-red-600" wire:click="removeItem('{{ $id }}')">{{ __('shop.cart.remove') }}</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="flex flex-col md:flex-row justify-between gap-6">
            <button type="button" class="btn btn-secondary" wire:click="clearCart">{{ __('shop.cart.clear') }}</button>
            <div class="bg-white rounded-lg shadow p-6 md:max-w-sm w-full">
                <h5 class="text-lg font-semibold mb-4">{{ __('shop.cart.order_summary') }}</h5>
                <div class="flex justify-between mb-2">
                    <span>{{ __('shop.cart.subtotal') }}:</span>
                    <strong>{{ format_price($this->calculateTotal()) }}</strong>
                </div>
                <div class="flex justify-between mb-3 text-gray-600">
                    <span>{{ __('checkout.shipping') }}:</span>
                    <span>{{ __('shop.cart.shipping_calc') }}</span>
                </div>
                <hr class="my-3">
                <div class="flex justify-between mb-4">
                    <span>{{ __('shop.cart.total') }}:</span>
                    <strong>{{ format_price($this->calculateTotal()) }}</strong>
                </div>
                <a href="{{ route('checkout.initiate') }}" class="btn btn-primary w-full text-center">{{ __('shop.cart.proceed_checkout') }}</a>
            </div>
        </div>
    @else
        <div class="bg-white rounded-lg shadow p-8 text-center">
            <h4 class="text-xl font-semibold mb-2">{{ __('shop.cart.empty') }}</h4>
            <p class="text-gray-600 mb-4">{{ __('shop.cart.empty_hint') }}</p>
            <a href="{{ route('products.index') }}" class="btn btn-primary">{{ __('shop.cart.continue_shopping') }}</a>
        </div>
    @endif
</div>
