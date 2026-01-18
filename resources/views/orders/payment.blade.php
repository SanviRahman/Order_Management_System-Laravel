@extends('layouts.app')

@section('title', 'Payment - Order Management System')

@section('header-title', 'Payment for Order: ' . $order->order_number)
@section('header-subtitle', 'Complete your payment')

@section('content')
<div class="py-6">
    <div class="max-w-2xl mx-auto">
        <div class="bg-white shadow rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Select Payment Method</h3>
            </div>

            <form action="{{ route('orders.payment.process', $order->id) }}" method="POST">
                @csrf

                <div class="p-6">
                    <!-- Order Summary -->
                    <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                        <h4 class="font-medium text-gray-900 mb-3">Order Summary</h4>
                        <div class="space-y-2">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Order Number</span>
                                <span class="font-medium">{{ $order->order_number }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Order Date</span>
                                <span class="font-medium">{{ $order->created_at->format('M d, Y') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Total Amount</span>
                                <span class="font-bold text-lg text-blue-600">
                                    ৳{{ number_format($order->total_amount, 2) }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Methods -->
                    <div class="mb-6">
                        <h4 class="font-medium text-gray-900 mb-3">Select Payment Method</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <input type="radio" id="cash" name="payment_method" value="cash" class="hidden peer">
                                <label for="cash"
                                    class="flex items-center p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:bg-gray-50 peer-checked:border-blue-500 peer-checked:bg-blue-50">
                                    <i class="fas fa-money-bill-wave text-2xl text-green-600 mr-3"></i>
                                    <div>
                                        <p class="font-medium">Cash on Delivery</p>
                                        <p class="text-sm text-gray-500">Pay when you receive the order</p>
                                    </div>
                                </label>
                            </div>

                            <div>
                                <input type="radio" id="bkash" name="payment_method" value="bkash" class="hidden peer">
                                <label for="bkash"
                                    class="flex items-center p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:bg-gray-50 peer-checked:border-blue-500 peer-checked:bg-blue-50">
                                    <i class="fas fa-mobile-alt text-2xl text-pink-600 mr-3"></i>
                                    <div>
                                        <p class="font-medium">bKash</p>
                                        <p class="text-sm text-gray-500">Mobile banking</p>
                                    </div>
                                </label>
                            </div>

                            <div>
                                <input type="radio" id="nagad" name="payment_method" value="nagad" class="hidden peer">
                                <label for="nagad"
                                    class="flex items-center p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:bg-gray-50 peer-checked:border-blue-500 peer-checked:bg-blue-50">
                                    <i class="fas fa-wallet text-2xl text-orange-600 mr-3"></i>
                                    <div>
                                        <p class="font-medium">Nagad</p>
                                        <p class="text-sm text-gray-500">Mobile financial service</p>
                                    </div>
                                </label>
                            </div>

                            <div>
                                <input type="radio" id="card" name="payment_method" value="card" class="hidden peer">
                                <label for="card"
                                    class="flex items-center p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:bg-gray-50 peer-checked:border-blue-500 peer-checked:bg-blue-50">
                                    <i class="fas fa-credit-card text-2xl text-purple-600 mr-3"></i>
                                    <div>
                                        <p class="font-medium">Credit/Debit Card</p>
                                        <p class="text-sm text-gray-500">Visa, MasterCard</p>
                                    </div>
                                </label>
                            </div>
                        </div>
                        @error('payment_method')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Payment Instructions -->
                    <div id="paymentInstructions" class="hidden mb-6 p-4 bg-blue-50 rounded-lg">
                        <h4 class="font-medium text-blue-900 mb-2">Payment Instructions</h4>
                        <p id="instructionText" class="text-sm text-blue-700"></p>
                    </div>

                    <!-- Form Actions -->
                    <div class="flex justify-between">
                        <a href="{{ route('orders.show', $order->id) }}"
                            class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300">
                            <i class="fas fa-arrow-left mr-2"></i> Back to Order
                        </a>
                        <button type="submit" id="submitPayment" disabled
                            class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed">
                            <i class="fas fa-lock mr-2"></i> Proceed to Payment
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Payment method selection
const paymentMethods = document.querySelectorAll('input[name="payment_method"]');
const instructions = document.getElementById('paymentInstructions');
const instructionText = document.getElementById('instructionText');
const submitButton = document.getElementById('submitPayment');

// Payment instructions for each method
const paymentInstructions = {
    cash: 'Your order will be delivered and you can pay with cash to the delivery person.',
    bkash: 'Please send payment to bKash number: 017XXXXXXXX. Use your order number as reference.',
    nagad: 'Please send payment to Nagad number: 017XXXXXXXX. Use your order number as reference.',
    card: 'You will be redirected to secure payment gateway. Please have your card details ready.'
};

paymentMethods.forEach(method => {
    method.addEventListener('change', function() {
        if (this.checked) {
            instructions.classList.remove('hidden');
            instructionText.textContent = paymentInstructions[this.value];
            submitButton.disabled = false;
        }
    });
});
</script>
@endpush