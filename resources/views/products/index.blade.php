@extends('layouts.app')

@section('title', 'Products - Order Management System')

@section('header-title', 'Products')
@section('header-subtitle', 'Browse our product catalog')

@section('header-actions')
@if(auth()->user()->role === 'admin')
<a href="{{ route('products.create') }}"
    class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
    <i class="fas fa-plus mr-2"></i> Add Product
</a>
@endif
@endsection

@section('content')
<div class="py-6">
    @if($products->count() > 0)
    <!-- Products Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @foreach($products as $product)
        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300">
            <!-- Product Image -->
            <div class="h-48 overflow-hidden">
                @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                    class="w-full h-full object-cover">
                @else
                <div class="w-full h-full bg-gray-200 flex items-center justify-center">
                    <i class="fas fa-box text-4xl text-gray-400"></i>
                </div>
                @endif
            </div>

            <!-- Product Info -->
            <div class="p-4">
                <h3 class="font-semibold text-lg text-gray-900 mb-2 truncate">{{ $product->name }}</h3>

                @if($product->description)
                <p class="text-gray-600 text-sm mb-3 line-clamp-2">{{ $product->description }}</p>
                @endif

                <div class="flex items-center justify-between mb-4">
                    <span class="text-xl font-bold text-blue-600">
                        ৳{{ number_format($product->price, 2) }}
                    </span>
                    <span class="px-2 py-1 text-xs font-semibold rounded-full 
                            {{ $product->stock > 10 ? 'bg-green-100 text-green-800' : 
                               ($product->stock > 0 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                        {{ $product->stock > 0 ? $product->stock . ' in stock' : 'Out of stock' }}
                    </span>
                </div>

                <!-- Action Buttons -->
                <div class="flex space-x-2">
                    <a href="{{ route('products.show', $product->id) }}"
                        class="flex-1 text-center bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 transition-colors">
                        <i class="fas fa-eye mr-1"></i> View Details
                    </a>

                    @if(auth()->user()->role === 'admin')
                    <a href="{{ route('products.edit', $product->id) }}"
                        class="px-3 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300">
                        <i class="fas fa-edit"></i>
                    </a>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Pagination -->
    @if($products->hasPages())
    <div class="mt-8">
        {{ $products->links() }}
    </div>
    @endif
    @else
    <!-- No Products Found -->
    <div class="bg-white rounded-lg shadow-md p-8 text-center">
        <i class="fas fa-box-open text-5xl text-gray-300 mb-4"></i>
        <h3 class="text-xl font-semibold text-gray-900 mb-2">No Products Found</h3>
        <p class="text-gray-600 mb-6">There are no products available at the moment.</p>
        @if(auth()->user()->role === 'admin')
        <a href="{{ route('products.create') }}"
            class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">
            <i class="fas fa-plus mr-2"></i> Add Your First Product
        </a>
        @endif
    </div>
    @endif
</div>
@endsection

@push('styles')
<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
@endpush