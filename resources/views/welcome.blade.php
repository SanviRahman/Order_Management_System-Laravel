@extends('layouts.app')

@section('title', 'Welcome - Order Management System')

@section('content')
<div class="min-h-screen flex items-center justify-center">
    <div class="text-center">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">Order Management System</h1>
        <p class="text-xl text-gray-600 mb-8">A complete solution for managing orders, products, and users</p>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            <div class="bg-white p-6 rounded-lg shadow">
                <i class="fas fa-shopping-cart text-4xl text-blue-600 mb-4"></i>
                <h3 class="text-lg font-semibold mb-2">Order Management</h3>
                <p class="text-gray-600">Create, track, and manage orders efficiently</p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow">
                <i class="fas fa-box text-4xl text-green-600 mb-4"></i>
                <h3 class="text-lg font-semibold mb-2">Product Catalog</h3>
                <p class="text-gray-600">Manage products with inventory control</p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow">
                <i class="fas fa-users text-4xl text-purple-600 mb-4"></i>
                <h3 class="text-lg font-semibold mb-2">User Management</h3>
                <p class="text-gray-600">Role-based access for admin and users</p>
            </div>
        </div>
        
        @guest
        <div class="space-x-4">
            <a href="{{ route('login') }}" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 font-medium">
                <i class="fas fa-sign-in-alt mr-2"></i>Login
            </a>
            <a href="{{ route('register') }}" class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 font-medium">
                <i class="fas fa-user-plus mr-2"></i>Register
            </a>
        </div>
        @endguest
        
        @auth
        <div>
            <a href="{{ route('dashboard') }}" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 font-medium">
                <i class="fas fa-tachometer-alt mr-2"></i>Go to Dashboard
            </a>
        </div>
        @endauth
    </div>
</div>
@endsection