@extends('layouts.app')

@section('title', __('checkout.title'))

@php
    $checkoutUi = [
        'processing' => __('checkout.processing'),
        'currency' => __('shop.currency'),
    ];
@endphp

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">{{ __('checkout.title') }}</h1>
            <p class="text-gray-500 mt-1">{{ __('checkout.subtitle') }}</p>
        </div>

        <div class="flex items-center justify-center mb-8">
            <div class="flex items-center gap-4 text-sm">
                <div class="flex items-center text-gray-400">
                    <div class="w-8 h-8 rounded-full bg-green-500 flex items-center justify-center ms-2">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <span class="text-green-600 font-medium">{{ __('checkout.steps.cart') }}</span>
                </div>
                <div class="w-12 h-0.5 bg-indigo-600"></div>
                <div class="flex items-center text-indigo-600">
                    <div class="w-8 h-8 rounded-full bg-indigo-600 flex items-center justify-center ms-2">
                        <span class="text-white font-bold text-xs">۲</span>
                    </div>
                    <span class="font-semibold">{{ __('checkout.steps.checkout') }}</span>
                </div>
                <div class="w-12 h-0.5 bg-gray-300"></div>
                <div class="flex items-center text-gray-400">
                    <div class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center ms-2">
                        <span class="text-gray-500 font-bold text-xs">۳</span>
                    </div>
                    <span>{{ __('checkout.steps.confirmation') }}</span>
                </div>
            </div>
        </div>

        @if ($errors->any())
            <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
                <div class="flex items-start">
                    <svg class="w-5 h-5 text-red-500 mt-0.5 ms-3 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                    </svg>
                    <div>
                        <h3 class="text-sm font-semibold text-red-800 mb-1">{{ __('checkout.errors_title') }}</h3>
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li class="text-sm text-red-700">{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        <div class="lg:grid lg:grid-cols-12 lg:gap-8">

            <div class="lg:col-span-7">
                <form action="{{ route('checkout.process') }}" method="POST" id="checkout-form">
                    @csrf
                    <input type="hidden" name="has_physical_products" value="{{ $hasPhysicalProducts ? 1 : 0 }}">
                    <input type="hidden" name="shipping_cost" id="shipping_cost_input" value="0">

                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6">
                        <div class="px-6 py-4 border-b border-gray-100">
                            <div class="flex items-center">
                                <div class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center ms-3">
                                    <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                </div>
                                <h2 class="text-lg font-semibold text-gray-900">{{ __('checkout.contact') }}</h2>
                            </div>
                        </div>
                        <div class="px-6 py-5">
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-1.5">
                                    {{ __('checkout.email') }} <span class="text-red-500">{{ __('checkout.required') }}</span>
                                </label>
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    required
                                    placeholder="{{ __('checkout.email_placeholder') }}"
                                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-colors @error('email') border-red-500 @enderror"
                                >
                                @error('email')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    @if($hasPhysicalProducts)
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6">
                        <div class="px-6 py-4 border-b border-gray-100">
                            <div class="flex items-center">
                                <div class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center ms-3">
                                    <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                </div>
                                <h2 class="text-lg font-semibold text-gray-900">{{ __('checkout.shipping_info') }}</h2>
                            </div>
                        </div>
                        <div class="px-6 py-5 space-y-5">
                            <div>
                                <label for="shipping_address" class="block text-sm font-medium text-gray-700 mb-1.5">
                                    {{ __('checkout.shipping_address_label') }} <span class="text-red-500">{{ __('checkout.required') }}</span>
                                </label>
                                <textarea
                                    id="shipping_address"
                                    name="shipping_address"
                                    required
                                    rows="3"
                                    placeholder="{{ __('checkout.shipping_address_placeholder') }}"
                                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-colors resize-none @error('shipping_address') border-red-500 @enderror"
                                >{{ old('shipping_address') }}</textarea>
                                @error('shipping_address')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="shipping_method" class="block text-sm font-medium text-gray-700 mb-1.5">
                                    {{ __('checkout.shipping_method') }} <span class="text-red-500">{{ __('checkout.required') }}</span>
                                </label>
                                <div class="space-y-2">
                                    @foreach($shippingMethods as $method)
                                        <label class="flex items-center justify-between p-4 border border-gray-200 rounded-lg cursor-pointer hover:border-indigo-300 hover:bg-indigo-50 transition-colors has-[:checked]:border-indigo-500 has-[:checked]:bg-indigo-50">
                                            <div class="flex items-center">
                                                <input
                                                    type="radio"
                                                    name="shipping_method_id"
                                                    id="shipping_method_{{ $method->id }}"
                                                    value="{{ $method->id }}"
                                                    data-base-rate="{{ $method->base_rate }}"
                                                    class="h-4 w-4 text-indigo-600 border-gray-300 focus:ring-indigo-500"
                                                    {{ $loop->first ? 'checked' : '' }}
                                                >
                                                <div class="ms-3">
                                                    <span class="text-sm font-medium text-gray-900">{{ $method->name }}</span>
                                                    @if(isset($method->estimated_delivery_time))
                                                        <span class="text-xs text-gray-500 ms-2">{{ $method->estimated_delivery_time }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                            <span class="text-sm font-semibold text-gray-900 shipping-rate-label">{{ format_price($method->base_rate) }}</span>
                                        </label>
                                    @endforeach
                                </div>
                                @error('shipping_method_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="pt-2 border-t border-gray-100">
                                <label class="flex items-start cursor-pointer group">
                                    <div class="flex items-center h-5 mt-0.5">
                                        <input
                                            type="checkbox"
                                            id="dropship"
                                            name="dropship"
                                            class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                                        >
                                    </div>
                                    <div class="ms-3">
                                        <span class="text-sm font-medium text-gray-700 group-hover:text-gray-900">{{ __('checkout.dropship.title') }}</span>
                                        <p class="text-xs text-gray-500 mt-0.5">{{ __('checkout.dropship.hint') }}</p>
                                    </div>
                                </label>
                            </div>

                            <div id="dropship-supplier" class="hidden pt-2">
                                <label for="supplier_id" class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('checkout.dropship.supplier') }}</label>
                                <select
                                    id="supplier_id"
                                    name="supplier_id"
                                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-colors"
                                >
                                    @foreach(config('dropshipping.suppliers') as $supplierId => $supplier)
                                        <option value="{{ $supplierId }}">{{ $supplier['name'] }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div id="recipient-info" class="hidden space-y-4 pt-2 border-t border-gray-100">
                                <h3 class="text-sm font-semibold text-gray-800">{{ __('checkout.dropship.recipient_details') }}</h3>
                                <div>
                                    <label for="recipient_name" class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('checkout.dropship.recipient_name') }}</label>
                                    <input
                                        type="text"
                                        id="recipient_name"
                                        name="recipient_name"
                                        value="{{ old('recipient_name') }}"
                                        placeholder="{{ __('checkout.dropship.recipient_name_placeholder') }}"
                                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-colors"
                                    >
                                </div>
                                <div>
                                    <label for="recipient_email" class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('checkout.dropship.recipient_email') }}</label>
                                    <input
                                        type="email"
                                        id="recipient_email"
                                        name="recipient_email"
                                        value="{{ old('recipient_email') }}"
                                        placeholder="{{ __('checkout.dropship.recipient_email_placeholder') }}"
                                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-colors"
                                    >
                                </div>
                                <div>
                                    <label for="gift_message" class="block text-sm font-medium text-gray-700 mb-1.5">
                                        {{ __('checkout.dropship.gift_message') }}
                                        <span class="text-gray-400 font-normal">{{ __('checkout.dropship.optional') }}</span>
                                    </label>
                                    <textarea
                                        id="gift_message"
                                        name="gift_message"
                                        rows="2"
                                        placeholder="{{ __('checkout.dropship.gift_message_placeholder') }}"
                                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-colors resize-none"
                                    >{{ old('gift_message') }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    @if($total > 0)
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6">
                        <div class="px-6 py-4 border-b border-gray-100">
                            <div class="flex items-center">
                                <div class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center ms-3">
                                    <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                                    </svg>
                                </div>
                                <h2 class="text-lg font-semibold text-gray-900">{{ __('checkout.payment_method') }}</h2>
                            </div>
                        </div>
                        <div class="px-6 py-5 space-y-4">
                            <div class="flex rounded-lg border border-gray-200 p-1 bg-gray-50 gap-1">
                                <button
                                    type="button"
                                    id="tab-stripe"
                                    data-method="stripe"
                                    onclick="selectPaymentMethod('stripe')"
                                    class="flex-1 flex items-center justify-center gap-2 py-2.5 px-4 rounded-md text-sm font-medium transition-all"
                                >
                                    {{ __('checkout.credit_card') }}
                                </button>
                                <button
                                    type="button"
                                    id="tab-paypal"
                                    data-method="paypal"
                                    onclick="selectPaymentMethod('paypal')"
                                    class="flex-1 flex items-center justify-center gap-2 py-2.5 px-4 rounded-md text-sm font-medium transition-all"
                                >
                                    {{ __('checkout.paypal') }}
                                </button>
                            </div>
                            <input type="hidden" id="payment_method" name="payment_method" value="stripe">

                            <div id="stripe-payment" class="space-y-3">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('checkout.card_details') }}</label>
                                    <div
                                        id="card-element"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-white focus-within:ring-2 focus-within:ring-indigo-500 focus-within:border-transparent transition-colors"
                                    ></div>
                                    <div id="card-errors" role="alert" class="mt-2 text-sm text-red-600 flex items-center gap-1 min-h-5">
                                        <svg id="card-error-icon" class="w-4 h-4 hidden shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                        </svg>
                                        <span id="card-error-message"></span>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2 text-xs text-gray-500">
                                    <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                    </svg>
                                    {{ __('checkout.secure_payment') }}
                                </div>
                            </div>

                            <div id="paypal-payment" class="hidden">
                                <div id="paypal-button-container" class="min-h-12"></div>
                                <input type="hidden" name="paypal_payment_id" id="paypal_payment_id">
                            </div>
                        </div>
                    </div>
                    @endif

                    <button
                        type="submit"
                        id="submit-button"
                        class="w-full bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 text-white font-semibold py-4 px-6 rounded-xl transition-colors duration-200 flex items-center justify-center gap-2 text-base shadow-sm disabled:opacity-60 disabled:cursor-not-allowed"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        {{ $total > 0 ? __('checkout.complete_purchase') : __('checkout.complete_order') }}
                    </button>

                    <p class="text-center text-xs text-gray-500 mt-3">
                        {{ __('checkout.terms') }}
                        <a href="#" class="text-indigo-600 hover:underline">{{ __('checkout.terms_of_service') }}</a>
                        {{ __('checkout.and') }}
                        <a href="#" class="text-indigo-600 hover:underline">{{ __('checkout.privacy_policy') }}</a>
                        {{ __('checkout.terms_suffix') }}
                    </p>
                </form>
            </div>

            <div class="lg:col-span-5 mt-8 lg:mt-0">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 sticky top-6">
                    <div class="px-6 py-4 border-b border-gray-100">
                        <div class="flex items-center">
                            <div class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center ms-3">
                                <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                </svg>
                            </div>
                            <h2 class="text-lg font-semibold text-gray-900">{{ __('checkout.order_summary') }}</h2>
                        </div>
                    </div>

                    <div class="px-6 py-4 divide-y divide-gray-100 max-h-72 overflow-y-auto">
                        @foreach($cart as $productId => $item)
                            <div class="py-3 flex items-start gap-3">
                                <div class="w-10 h-10 rounded-lg bg-gray-100 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                    </svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-900 truncate">{{ $item['name'] }}</p>
                                    <p class="text-xs text-gray-500 mt-0.5">{{ __('checkout.qty') }}: {{ $item['quantity'] }}</p>
                                </div>
                                <span class="text-sm font-semibold text-gray-900 shrink-0">
                                    {{ format_price($item['price'] * $item['quantity']) }}
                                </span>
                            </div>
                        @endforeach
                    </div>

                    <div class="px-6 py-4 border-t border-gray-100 space-y-3">
                        <div class="flex justify-between text-sm text-gray-600">
                            <span>{{ __('checkout.subtotal') }}</span>
                            <span id="subtotal-amount" data-amount="{{ $total }}">{{ format_price($total) }}</span>
                        </div>

                        @if($hasPhysicalProducts)
                            <div class="flex justify-between text-sm text-gray-600" id="shipping-cost">
                                <span>{{ __('checkout.shipping') }}</span>
                                <span data-amount="0">{{ format_price(0) }}</span>
                            </div>
                        @endif

                        <div class="flex justify-between text-base font-bold text-gray-900 pt-3 border-t border-gray-200">
                            <span>{{ __('checkout.total') }}</span>
                            <span id="total-amount" data-amount="{{ $total }}">{{ format_price($total) }}</span>
                        </div>
                    </div>

                    <div class="px-6 py-4 border-t border-gray-100 bg-gray-50 rounded-b-xl">
                        <div class="flex items-center justify-center gap-6 text-xs text-gray-500">
                            <div class="flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                </svg>
                                {{ __('checkout.secure_checkout') }}
                            </div>
                            <div class="flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                </svg>
                                {{ __('checkout.buyer_protection') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const checkoutUi = @json($checkoutUi);

    function formatCheckoutPrice(amount) {
        const value = Math.round(Number(amount) || 0);
        return new Intl.NumberFormat('fa-IR').format(value) + ' ' + checkoutUi.currency;
    }

    document.addEventListener('DOMContentLoaded', function() {
        const dropshipCheckbox = document.getElementById('dropship');
        const recipientInfo = document.getElementById('recipient-info');
        const dropshipSupplier = document.getElementById('dropship-supplier');

        if (dropshipCheckbox) {
            dropshipCheckbox.addEventListener('change', function() {
                const isChecked = this.checked;
                recipientInfo.classList.toggle('hidden', !isChecked);
                dropshipSupplier.classList.toggle('hidden', !isChecked);
            });
        }

        const shippingMethodRadios = document.querySelectorAll('input[name="shipping_method_id"]');
        const shippingCostElement = document.querySelector('#shipping-cost span:last-child');
        const totalAmountElement = document.getElementById('total-amount');
        const shippingCostInput = document.getElementById('shipping_cost_input');
        const subtotal = {{ $total }};

        function updateShippingDisplay(rate) {
            if (shippingCostElement) {
                shippingCostElement.textContent = formatCheckoutPrice(rate);
                shippingCostElement.dataset.amount = rate;
            }
            if (shippingCostInput) {
                shippingCostInput.value = rate.toFixed(2);
            }
            if (totalAmountElement) {
                const total = subtotal + rate;
                totalAmountElement.textContent = formatCheckoutPrice(total);
                totalAmountElement.dataset.amount = total;
            }
        }

        shippingMethodRadios.forEach(function(radio) {
            radio.addEventListener('change', function() {
                const shippingRate = parseFloat(this.dataset.baseRate) || 0;
                updateShippingDisplay(shippingRate);
            });
        });

        const checkedRadio = document.querySelector('input[name="shipping_method_id"]:checked');
        if (checkedRadio) {
            updateShippingDisplay(parseFloat(checkedRadio.dataset.baseRate) || 0);
        }
    });

    const TAB_ACTIVE_CLASSES = ['bg-white', 'shadow-sm', 'text-gray-900', 'border', 'border-gray-200'];
    const TAB_INACTIVE_CLASSES = ['text-gray-500', 'hover:text-gray-700'];
    const paymentPanels = { stripe: 'stripe-payment', paypal: 'paypal-payment' };

    function selectPaymentMethod(method) {
        document.getElementById('payment_method').value = method;

        Object.keys(paymentPanels).forEach(function(key) {
            const panel = document.getElementById(paymentPanels[key]);
            const tab = document.getElementById('tab-' + key);
            const isActive = key === method;

            if (panel) panel.classList.toggle('hidden', !isActive);
            if (tab) {
                TAB_ACTIVE_CLASSES.forEach(cls => tab.classList.toggle(cls, isActive));
                TAB_INACTIVE_CLASSES.forEach(cls => tab.classList.toggle(cls, !isActive));
            }
        });
    }

    selectPaymentMethod('stripe');
</script>

@if($total > 0)
<script src="https://js.stripe.com/v3/"></script>
<script src="https://www.paypal.com/sdk/js?client-id={{ config('services.paypal.client_id') }}&currency=USD"></script>
<script>
    const stripe = Stripe('{{ config('services.stripe.key') }}');
    const elements = stripe.elements();
    const cardStyle = {
        base: {
            color: '#111827',
            fontFamily: 'IRANSans, ui-sans-serif, system-ui, sans-serif',
            fontSize: '15px',
            fontSmoothing: 'antialiased',
            '::placeholder': { color: '#9ca3af' },
        },
        invalid: { color: '#dc2626', iconColor: '#dc2626' },
    };
    const card = elements.create('card', { style: cardStyle });
    card.mount('#card-element');

    card.on('change', function(event) {
        const errorIcon = document.getElementById('card-error-icon');
        const errorMessage = document.getElementById('card-error-message');
        if (event.error) {
            errorIcon.classList.remove('hidden');
            errorMessage.textContent = event.error.message;
        } else {
            errorIcon.classList.add('hidden');
            errorMessage.textContent = '';
        }
    });

    const form = document.getElementById('checkout-form');
    const paymentMethodInput = document.getElementById('payment_method');
    const submitButton = document.getElementById('submit-button');
    let originalButtonHTML = null;

    function setButtonLoading(loading) {
        if (!submitButton) return;
        if (!loading && originalButtonHTML !== null) {
            submitButton.disabled = false;
            submitButton.innerHTML = originalButtonHTML;
            return;
        }
        if (loading) {
            if (originalButtonHTML === null) {
                originalButtonHTML = submitButton.innerHTML;
            }
            submitButton.disabled = true;
            submitButton.innerHTML = '<svg class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>' + checkoutUi.processing;
        }
    }

    form.addEventListener('submit', async (event) => {
        if (paymentMethodInput.value === 'stripe') {
            event.preventDefault();
            setButtonLoading(true);

            const {token, error} = await stripe.createToken(card);

            if (error) {
                document.getElementById('card-error-icon').classList.remove('hidden');
                document.getElementById('card-error-message').textContent = error.message;
                setButtonLoading(false);
            } else {
                const hiddenInput = document.createElement('input');
                hiddenInput.setAttribute('type', 'hidden');
                hiddenInput.setAttribute('name', 'stripeToken');
                hiddenInput.setAttribute('value', token.id);
                form.appendChild(hiddenInput);
                form.submit();
            }
        }
    });

    if (document.getElementById('paypal-button-container')) {
        paypal.Buttons({
            createOrder: function(data, actions) {
                const totalEl = document.getElementById('total-amount');
                const amount = totalEl?.dataset?.amount || totalEl?.textContent?.replace(/[^\d.]/g, '') || '0';
                return actions.order.create({
                    purchase_units: [{ amount: { value: String(parseFloat(amount).toFixed(2)) } }]
                });
            },
            onApprove: function(data, actions) {
                return actions.order.capture().then(function(details) {
                    document.getElementById('paypal_payment_id').value = details.id;
                    form.submit();
                });
            }
        }).render('#paypal-button-container');
    }
</script>
@endif
@endpush
@endsection
