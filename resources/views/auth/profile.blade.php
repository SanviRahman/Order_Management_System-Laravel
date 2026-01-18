@extends('layouts.app')

@section('title', 'My Profile - Order Management System')

@section('header-title', 'My Profile')
@section('header-subtitle', 'Manage your account information')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white shadow overflow-hidden sm:rounded-lg">
        <div class="px-4 py-5 sm:px-6 flex justify-between items-center">
            <div>
                <h3 class="text-lg leading-6 font-medium text-gray-900">
                    Profile Information
                </h3>
                <p class="mt-1 max-w-2xl text-sm text-gray-500">
                    Update your personal details and password
                </p>
            </div>
            <span
                class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $user->role === 'admin' ? 'bg-purple-100 text-purple-800' : 'bg-green-100 text-green-800' }}">
                {{ ucfirst($user->role) }} Account
            </span>
        </div>

        <form action="{{ route('profile.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="border-t border-gray-200 px-4 py-5 sm:p-6">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <!-- Name -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">
                            Full Name *
                        </label>
                        <input type="text" name="name" id="name" required value="{{ old('name', $user->name) }}"
                            class="mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                        @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">
                            Email Address *
                        </label>
                        <input type="email" name="email" id="email" required value="{{ old('email', $user->email) }}"
                            class="mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                        @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Phone -->
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700">
                            Phone Number
                        </label>
                        <input type="tel" name="phone" id="phone" value="{{ old('phone', $user->phone) }}"
                            class="mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"
                            placeholder="+8801XXXXXXXXX">
                    </div>

                    <!-- Role (Readonly) -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">
                            Account Type
                        </label>
                        <div class="mt-1">
                            <input type="text" value="{{ ucfirst($user->role) }}"
                                class="block w-full bg-gray-100 border-gray-300 rounded-md shadow-sm sm:text-sm"
                                readonly>
                        </div>
                    </div>

                    <!-- Address -->
                    <div class="sm:col-span-2">
                        <label for="address" class="block text-sm font-medium text-gray-700">
                            Address
                        </label>
                        <textarea name="address" id="address" rows="3"
                            class="mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">{{ old('address', $user->address) }}</textarea>
                    </div>

                    <!-- Password Change Section -->
                    <div class="sm:col-span-2 border-t pt-6 mt-6">
                        <h4 class="text-lg font-medium text-gray-900 mb-4">Change Password</h4>

                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                            <!-- Current Password -->
                            <div>
                                <label for="current_password" class="block text-sm font-medium text-gray-700">
                                    Current Password
                                </label>
                                <input type="password" name="current_password" id="current_password"
                                    class="mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                @error('current_password')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- New Password -->
                            <div>
                                <label for="new_password" class="block text-sm font-medium text-gray-700">
                                    New Password
                                </label>
                                <input type="password" name="new_password" id="new_password"
                                    class="mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                @error('new_password')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Confirm New Password -->
                            <div class="sm:col-span-2">
                                <label for="new_password_confirmation" class="block text-sm font-medium text-gray-700">
                                    Confirm New Password
                                </label>
                                <input type="password" name="new_password_confirmation" id="new_password_confirmation"
                                    class="mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                            </div>
                        </div>

                        <p class="mt-2 text-sm text-gray-500">
                            Leave password fields empty if you don't want to change your password.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="px-4 py-3 bg-gray-50 text-right sm:px-6">
                <a href="{{ route('dashboard') }}"
                    class="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 mr-3">
                    Cancel
                </a>
                <button type="submit"
                    class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    <i class="fas fa-save mr-2"></i> Update Profile
                </button>
            </div>
        </form>

        <!-- Account Stats -->
        <div class="border-t border-gray-200 px-4 py-5 sm:p-6">
            <h4 class="text-lg font-medium text-gray-900 mb-4">Account Statistics</h4>
            <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
                <div class="bg-blue-50 p-4 rounded-lg">
                    <p class="text-sm font-medium text-blue-600">Total Orders</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $user->orders->count() }}</p>
                </div>
                <div class="bg-green-50 p-4 rounded-lg">
                    <p class="text-sm font-medium text-green-600">Member Since</p>
                    <p class="text-lg font-bold text-gray-900">{{ $user->created_at->format('M Y') }}</p>
                </div>
                <div class="bg-purple-50 p-4 rounded-lg">
                    <p class="text-sm font-medium text-purple-600">Last Login</p>
                    <p class="text-lg font-bold text-gray-900">Recently</p>
                </div>
                <div class="bg-yellow-50 p-4 rounded-lg">
                    <p class="text-sm font-medium text-yellow-600">Account Status</p>
                    <p class="text-lg font-bold text-green-600">Active</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection