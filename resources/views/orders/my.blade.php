@extends('layouts.app')

@section('title', 'My Orders - Order Management System')

@section('header-title', 'My Orders')
@section('header-subtitle', 'Your order history')

@section('content')
<div class="py-6">
    @if($orders->count() > 0)
    <div class="grid grid-cols-1 gap-6">
        @foreach($orders as $order)
        <div class="bg-white shadow rounded-lg overflow-hidden hover:shadow-md transition-shadow">
            <div class="p-6">
                <div class="flex flex-col md:flex-row md:items-center justify-between mb-4">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">
                            <a href="{{ route('orders.show', $order->id) }}" class="text-blue-600 hover:text-blue-900">
                                {{ $order->order_number }}
                            </a>
                        </h3>
                        <p class="text-sm text-gray-500 mt-1">
                            {{ $order->created_at->format('F d, Y - h:i A') }}
                        </p>
                    </div>
                    <div class="mt-2 md:mt-0 flex items-center space-x-4">
                        <span
                            class="px-3 py-1 rounded-full text-sm font-medium 
                                {{ $order->status == 'completed' ? 'bg-green-100 text-green-800' : 
                                   ($order->status == 'processing' ? 'bg-blue-100 text-blue-800' : 
                                   ($order->status == 'cancelled' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800')) }}">
                            {{ ucfirst($order->status) }}
                        </span>
                        <span class="text-lg font-bold text-gray-900">
                            ৳{{ number_format($order->total_amount, 2) }}
                        </span>
                    </div>
                </div>

                <!-- Order Items Preview -->
                <div class="mb-4">
                    <h4 class="text-sm font-medium text-gray-700 mb-2">Items:</h4>
                    <div class="flex flex-wrap gap-2">
                        @foreach($order->items->take(3) as $item)
                        <span class="px-2 py-1 bg-gray-100 text-gray-700 text-sm rounded">
                            {{ $item->product->name }} (x{{ $item->quantity }})
                        </span>
                        @endforeach
                        @if($order->items->count() > 3)
                        <span class="px-2 py-1 bg-gray-100 text-gray-700 text-sm rounded">
                            +{{ $order->items->count() - 3 }} more
                        </span>
                        @endif
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                    <div>
                        <span class="text-sm text-gray-600">
                            Shipping: {{ $order->shipping_address }}
                        </span>
                    </div>
                    <div class="flex space-x-3">
                        <a href="{{ route('orders.show', $order->id) }}"
                            class="inline-flex items-center px-3 py-1 border border-gray-300 rounded text-sm font-medium text-gray-700 hover:bg-gray-50">
                            <i class="fas fa-eye mr-1"></i> View Details
                        </a>
                        @if($order->payment_status !== 'paid')
                        <a href="{{ route('orders.payment.initiate', $order->id) }}"
                            class="inline-flex items-center px-3 py-1 bg-green-600 border border-transparent rounded text-sm font-medium text-white hover:bg-green-700">
                            <i class="fas fa-credit-card mr-1"></i> Pay Now
                        </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Pagination -->
    @if($orders->hasPages())
    <div class="mt-8">
        {{ $orders->links() }}
    </div>
    @endif
    @else
    <!-- No Orders -->
    <div class="bg-white rounded-lg shadow-md p-8 text-center">
        <i class="fas fa-shopping-cart text-5xl text-gray-300 mb-4"></i>
        <h3 class="text-xl font-semibold text-gray-900 mb-2">No Orders Found</h3>
        <p class="text-gray-600 mb-6">You haven't placed any orders yet.</p>
        <a href="{{ route('orders.create') }}"
            class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">
            <i class="fas fa-plus mr-2"></i> Create Your First Order
        </a>
    </div>
    @endif
</div>
@endsection