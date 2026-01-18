@extends('layouts.app')

@section('title', 'Edit Product - Order Management System')

@section('header-title', 'Edit Product: ' . $product->name)
@section('header-subtitle', 'Update product information')

@section('content')
<div class="py-6">
    <div class="max-w-3xl mx-auto">
        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
            <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="px-4 py-5 sm:p-6">
                    <div class="grid grid-cols-1 gap-6">
                        <!-- Current Image -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Current Image
                            </label>
                            @if($product->image)
                            <div class="flex items-center space-x-4">
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                    class="h-32 w-32 object-cover rounded-lg border border-gray-300">
                                <div>
                                    <button type="button" onclick="removeImage()"
                                        class="text-sm text-red-600 hover:text-red-800">
                                        <i class="fas fa-trash mr-1"></i> Remove Image
                                    </button>
                                    <input type="hidden" name="remove_image" id="removeImageInput" value="0">
                                </div>
                            </div>
                            @else
                            <div class="h-32 w-32 bg-gray-200 rounded-lg flex items-center justify-center">
                                <i class="fas fa-box text-3xl text-gray-400"></i>
                            </div>
                            @endif
                        </div>

                        <!-- Product Name -->
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700">
                                Product Name *
                            </label>
                            <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}" required
                                class="mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                            @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700">
                                Description
                            </label>
                            <textarea name="description" id="description" rows="3"
                                class="mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">{{ old('description', $product->description) }}</textarea>
                            @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Price, Stock, Status -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <label for="price" class="block text-sm font-medium text-gray-700">
                                    Price (৳) *
                                </label>
                                <input type="number" name="price" id="price" value="{{ old('price', $product->price) }}"
                                    required min="0" step="0.01"
                                    class="mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                @error('price')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="stock" class="block text-sm font-medium text-gray-700">
                                    Stock Quantity *
                                </label>
                                <input type="number" name="stock" id="stock" value="{{ old('stock', $product->stock) }}"
                                    required min="0"
                                    class="mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                @error('stock')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="status" class="block text-sm font-medium text-gray-700">
                                    Status *
                                </label>
                                <select name="status" id="status" required
                                    class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
                                    <option value="1" {{ old('status', $product->status) ? 'selected' : '' }}>Active
                                    </option>
                                    <option value="0" {{ !old('status', $product->status) ? 'selected' : '' }}>Inactive
                                    </option>
                                </select>
                                @error('status')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- New Image -->
                        <div>
                            <label for="image" class="block text-sm font-medium text-gray-700">
                                New Product Image (Optional)
                            </label>
                            <div class="mt-1 flex items-center">
                                <input type="file" name="image" id="image" accept="image/*"
                                    class="focus:ring-blue-500 focus:border-blue-500 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                            </div>
                            <p class="mt-1 text-sm text-gray-500">
                                Leave empty to keep current image
                            </p>
                            @error('image')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror

                            <!-- Image Preview -->
                            <div id="imagePreview" class="mt-3 hidden">
                                <p class="text-sm text-gray-700 mb-2">New Image Preview:</p>
                                <img id="previewImage" class="h-32 w-32 object-cover rounded-lg border border-gray-300">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="px-4 py-3 bg-gray-50 text-right sm:px-6">
                    <a href="{{ route('products.index') }}"
                        class="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 mr-3">
                        Cancel
                    </a>
                    <button type="submit"
                        class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <i class="fas fa-save mr-2"></i> Update Product
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Image preview functionality
document.getElementById('image').addEventListener('change', function(e) {
    const file = e.target.files[0];
    const preview = document.getElementById('previewImage');
    const previewContainer = document.getElementById('imagePreview');

    if (file) {
        const reader = new FileReader();

        reader.onload = function(e) {
            preview.src = e.target.result;
            previewContainer.classList.remove('hidden');
        }

        reader.readAsDataURL(file);
    } else {
        previewContainer.classList.add('hidden');
    }
});

// Remove image functionality
function removeImage() {
    if (confirm('Are you sure you want to remove the current image?')) {
        document.getElementById('removeImageInput').value = '1';
        document.querySelector('img[src*="storage/"]').style.opacity = '0.5';
    }
}
</script>
@endpush