@extends('layouts.app')

@section('title', 'Payment Gateway - Order Management System')

@section('header-title', 'Payment Processing')
@section('header-subtitle', 'Complete your payment securely')

@section('content')
<div class="py-6">
    <div class="max-w-md mx-auto">
        <div class="bg-white shadow rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Payment Gateway</h3>
            </div>

            <div class="p-6">
                <!-- Payment Details -->
                <div class="mb-6">
                    <div class="text-center mb-6">
                        <i class="fas fa-lock text-4xl text-green-600 mb-4"></i>
                        <h4 class="text-xl font-semibold text-gray-900">Secure Payment</h4>
                        <p class="text-gray-600 mt-2">You are being redirected to payment gateway</p>
                    </div>

                    <div class="p-4 bg-gray-50 rounded-lg mb-6">
                        <div class="space-y-2">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Order Number:</span>
                                <span class="font-medium">{{ $order->order_number }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Payment Method:</span>
                                <span class="font-medium">{{ ucfirst($payment_method) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Transaction ID:</span>
                                <span class="font-medium">{{ $transaction_id }}</span>
                            </div>
                            <div class="flex justify-between text-lg font-bold pt-2 border-t border-gray-200">
                                <span>Amount to Pay:</span>
                                <span class="text-blue-600">৳{{ number_format($order->total_amount, 2) }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Demo Payment Simulation -->
                    <div class="p-4 bg-yellow-50 border border-yellow-200 rounded-lg mb-6">
                        <p class="text-sm text-yellow-800">
                            <i class="fas fa-info-circle mr-1"></i>
                            This is a demo payment gateway. In real application, you would be redirected to actual
                            payment provider.
                        </p>
                    </div>

                    <!-- Simulated Payment Form -->
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Card Number (Demo)
                            </label>
                            <input type="text" value="4242 4242 4242 4242" readonly
                                class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-100">
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Expiry Date
                                </label>
                                <input type="text" value="12/25" readonly
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-100">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    CVV
                                </label>
                                <input type="text" value="123" readonly
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-100">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment Buttons -->
                <div class="grid grid-cols-2 gap-4">
                    <form action="{{ route('payment.callback') }}" method="GET" class="w-full">
                        <input type="hidden" name="transaction_id" value="{{ $transaction_id }}">
                        <input type="hidden" name="status" value="success">
                        <button type="submit"
                            class="w-full bg-green-600 text-white py-3 px-4 rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
                            <i class="fas fa-check-circle mr-2"></i> Simulate Success
                        </button>
                    </form>

                    <form action="{{ route('payment.callback') }}" method="GET" class="w-full">
                        <input type="hidden" name="transaction_id" value="{{ $transaction_id }}">
                        <input type="hidden" name="status" value="failed">
                        <button type="submit"
                            class="w-full bg-red-600 text-white py-3 px-4 rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                            <i class="fas fa-times-circle mr-2"></i> Simulate Failure
                        </button>
                    </form>
                </div>

                <div class="mt-4 text-center">
                    <a href="{{ route('orders.show', $order->id) }}" class="text-sm text-blue-600 hover:text-blue-500">
                        <i class="fas fa-arrow-left mr-1"></i> Cancel and return to order
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection