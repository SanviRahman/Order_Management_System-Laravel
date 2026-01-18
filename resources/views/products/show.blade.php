@extends('layouts.app')

@section('title', $product->name . ' - Order Management System')

@section('header-title', $product->name)
@section('header-subtitle', 'Product Details')

@section('header-actions')
<a href="{{ route('products.index') }}"
    class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300">
    <i class="fas fa-arrow-left mr-2"></i> Back to Products
</a>
@if(auth()->user()->role === 'admin')
<a href="{{ route('products.edit', $product->id) }}"
    class="inline-flex items-center px-4 py-2 bg-yellow-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-yellow-600">
    <i class="fas fa-edit mr-2"></i> Edit
</a>
@endif
@endsection

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto">
        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
            <div class="px-4 py-5 sm:px-6 flex flex-col md:flex-row">
                <!-- Product Image -->
                <div class="md:w-1/2 mb-6 md:mb-0 md:pr-8">
                    @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                        class="w-full h-auto rounded-lg shadow-md">
                    @else
                    <div class="w-full h-64 bg-gray-200 rounded-lg flex items-center justify-center">
                        <i class="fas fa-box text-6xl text-gray-400"></i>
                    </div>
                    @endif
                </div>

                <!-- Product Details -->
                <div class="md:w-1/2">
                    <div class="mb-6">
                        <h2 class="text-2xl font-bold text-gray-900 mb-2">{{ $product->name }}</h2>
                        <div class="flex items-center mb-4">
                            <span class="text-3xl font-bold text-blue-600">
                                ৳{{ number_format($product->price, 2) }}
                            </span>
                            <span
                                class="ml-4 px-3 py-1 text-sm font-semibold rounded-full 
                                {{ $product->stock > 10 ? 'bg-green-100 text-green-800' : 
                                   ($product->stock > 0 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                {{ $product->stock > 0 ? $product->stock . ' in stock' : 'Out of stock' }}
                            </span>
                        </div>

                        @if($product->description)
                        <div class="mb-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-2">Description</h3>
                            <p class="text-gray-700">{{ $product->description }}</p>
                        </div>
                        @endif

                        <div class="grid grid-cols-2 gap-4 mb-6">
                            <div>
                                <p class="text-sm font-medium text-gray-500">Product ID</p>
                                <p class="text-gray-900">#{{ $product->id }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">Status</p>
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                    {{ $product->status ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $product->status ? 'Active' : 'Inactive' }}
                                </span>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">Created</p>
                                <p class="text-gray-900">{{ $product->created_at->format('M d, Y') }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">Last Updated</p>
                                <p class="text-gray-900">{{ $product->updated_at->format('M d, Y') }}</p>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="space-y-3">
                            @if($product->stock > 0)
                            <a href="{{ route('orders.create') }}"
                                class="w-full inline-flex justify-center items-center px-4 py-3 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
                                <i class="fas fa-shopping-cart mr-2"></i> Add to Order
                            </a>
                            @endif

                            @if(auth()->user()->role === 'admin')
                            <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="w-full">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    onclick="return confirm('Are you sure you want to delete this product?')"
                                    class="w-full inline-flex justify-center items-center px-4 py-3 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                                    <i class="fas fa-trash mr-2"></i> Delete Product
                                </button>
                            </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Products (Optional) -->
        @if(isset($relatedProducts) && $relatedProducts->count() > 0)
        <div class="mt-8">
            <h3 class="text-xl font-semibold text-gray-900 mb-4">Related Products</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($relatedProducts as $related)
                <div class="bg-white rounded-lg shadow p-4">
                    <h4 class="font-semibold text-gray-900">{{ $related->name }}</h4>
                    <p class="text-blue-600 font-bold">৳{{ number_format($related->price, 2) }}</p>
                    <a href="{{ route('products.show', $related->id) }}"
                        class="text-sm text-blue-500 hover:text-blue-700">View Details →</a>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>
@endsection