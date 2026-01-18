@extends('layouts.app')

@section('title', 'User Dashboard')

@section('header-title', 'Welcome, ' . $user->name . '!')
@section('header-subtitle', 'Your personal dashboard')

@section('content')
<div class="space-y-6">
    <!-- User Stats -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <i class="fas fa-shopping-cart text-2xl text-blue-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Orders</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['total_orders'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <i class="fas fa-clock text-2xl text-yellow-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Pending Orders</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['pending_orders'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <i class="fas fa-check-circle text-2xl text-green-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Completed Orders</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['completed_orders'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <i class="fas fa-money-bill-wave text-2xl text-purple-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Spent</p>
                    <p class="text-2xl font-bold text-gray-900">৳{{ number_format($stats['total_spent'], 2) }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Orders -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <div>
                    <h3 class="text-lg font-medium text-gray-900">Recent Orders</h3>
                    <p class="mt-1 text-sm text-gray-600">Your last 5 orders</p>
                </div>
                <a href="{{ route('orders.create') }}"
                    class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 text-sm">
                    <i class="fas fa-plus mr-1"></i> New Order
                </a>
            </div>
            <div class="p-6">
                @if($recent_orders->count() > 0)
                <div class="space-y-4">
                    @foreach($recent_orders as $order)
                    <div class="p-4 border border-gray-200 rounded-lg hover:bg-gray-50">
                        <div class="flex justify-between items-start">
                            <div>
                                <a href="{{ route('orders.show', $order->id) }}"
                                    class="font-medium text-blue-600 hover:text-blue-900">
                                    {{ $order->order_number }}
                                </a>
                                <p class="text-sm text-gray-500 mt-1">
                                    {{ $order->created_at->format('M d, Y - h:i A') }}
                                </p>
                            </div>
                            <span
                                class="px-2 py-1 text-xs font-semibold rounded-full 
                                {{ $order->status == 'completed' ? 'bg-green-100 text-green-800' : 
                                   ($order->status == 'processing' ? 'bg-blue-100 text-blue-800' : 
                                   ($order->status == 'cancelled' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800')) }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </div>
                        <div class="mt-3 flex justify-between items-center">
                            <span class="text-lg font-bold text-gray-900">
                                ৳{{ number_format($order->total_amount, 2) }}
                            </span>
                            @if($order->payment_status != 'paid')
                            <a href="{{ route('orders.payment.initiate', $order->id) }}"
                                class="text-sm bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700">
                                <i class="fas fa-credit-card mr-1"></i> Pay Now
                            </a>
                            @else
                            <span class="text-sm px-2 py-1 rounded-full bg-green-100 text-green-800">
                                Paid
                            </span>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-8">
                    <i class="fas fa-shopping-cart text-4xl text-gray-300 mb-4"></i>
                    <h4 class="text-lg font-medium text-gray-900 mb-2">No orders yet</h4>
                    <p class="text-gray-500 mb-4">Start shopping and place your first order!</p>
                    <a href="{{ route('products.index') }}"
                        class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                        <i class="fas fa-shopping-bag mr-1"></i> Browse Products
                    </a>
                </div>
                @endif
            </div>
            @if($recent_orders->count() > 0)
            <div class="px-6 py-3 bg-gray-50 border-t border-gray-200">
                <a href="{{ route('orders.my') }}" class="text-sm text-blue-600 hover:text-blue-500">
                    View all your orders →
                </a>
            </div>
            @endif
        </div>

        <!-- Featured Products -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Featured Products</h3>
                <p class="mt-1 text-sm text-gray-600">Check out these products</p>
            </div>
            <div class="p-6">
                @if($featured_products->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @foreach($featured_products as $product)
                    <div class="border border-gray-200 rounded-lg overflow-hidden hover:shadow-md transition-shadow">
                        @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                            class="w-full h-40 object-cover">
                        @else
                        <div class="w-full h-40 bg-gray-100 flex items-center justify-center">
                            <i class="fas fa-box text-3xl text-gray-400"></i>
                        </div>
                        @endif
                        <div class="p-4">
                            <h4 class="font-medium text-gray-900 mb-2 truncate">{{ $product->name }}</h4>
                            <div class="flex justify-between items-center">
                                <span class="text-lg font-bold text-blue-600">
                                    ৳{{ number_format($product->price, 2) }}
                                </span>
                                <span
                                    class="text-sm px-2 py-1 rounded-full 
                                    {{ $product->stock > 10 ? 'bg-green-100 text-green-800' : 
                                       ($product->stock > 0 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                    {{ $product->stock > 0 ? $product->stock . ' in stock' : 'Out of stock' }}
                                </span>
                            </div>
                            <a href="{{ route('products.show', $product->id) }}"
                                class="mt-3 block w-full text-center bg-gray-100 text-gray-700 py-2 rounded hover:bg-gray-200 text-sm">
                                <i class="fas fa-eye mr-1"></i> View Details
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-8">
                    <i class="fas fa-box-open text-4xl text-gray-300 mb-4"></i>
                    <p class="text-gray-500">No products available at the moment.</p>
                </div>
                @endif
            </div>
            <div class="px-6 py-3 bg-gray-50 border-t border-gray-200">
                <a href="{{ route('products.index') }}" class="text-sm text-blue-600 hover:text-blue-500">
                    Browse all products →
                </a>
            </div>
        </div>
    </div>

    <!-- User Information -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Your Information</h3>
            <p class="mt-1 text-sm text-gray-600">Account details</p>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <p class="text-sm font-medium text-gray-500">Full Name</p>
                    <p class="mt-1 text-lg text-gray-900">{{ $user->name }}</p>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Email Address</p>
                    <p class="mt-1 text-lg text-gray-900">{{ $user->email }}</p>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Phone Number</p>
                    <p class="mt-1 text-lg text-gray-900">{{ $user->phone ?? 'Not provided' }}</p>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Account Type</p>
                    <p class="mt-1">
                        <span class="px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                            {{ ucfirst($user->role) }}
                        </span>
                    </p>
                </div>
                <div class="md:col-span-2">
                    <p class="text-sm font-medium text-gray-500">Shipping Address</p>
                    <p class="mt-1 text-lg text-gray-900">{{ $user->address ?? 'Not provided' }}</p>
                </div>
            </div>
            <div class="mt-6">
                <a href="{{ route('profile') }}" class="inline-flex items-center text-blue-600 hover:text-blue-900">
                    <i class="fas fa-edit mr-2"></i> Edit Profile
                </a>
            </div>
        </div>
    </div>
</div>
@endsection