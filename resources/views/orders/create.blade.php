@extends('layouts.app')

@section('title', 'Create Order - Order Management System')

@section('header-title', 'Create New Order')
@section('header-subtitle', 'Add products to your order')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Product Selection -->
            <div class="lg:col-span-2">
                <div class="bg-white shadow rounded-lg">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">Select Products</h3>
                    </div>
                    <div class="p-6">
                        <!-- Product Search -->
                        <div class="mb-6">
                            <input type="text" id="productSearch" placeholder="Search products by name..."
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <!-- Product Grid -->
                        <div id="productSelection" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($products as $product)
                            <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50"
                                data-product-id="{{ $product->id }}" data-product-name="{{ $product->name }}"
                                data-product-price="{{ $product->price }}" data-product-stock="{{ $product->stock }}">
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <h4 class="font-medium text-gray-900 mb-1">{{ $product->name }}</h4>
                                        <p class="text-sm text-gray-600 mb-2">৳{{ number_format($product->price, 2) }}
                                        </p>
                                        <p class="text-xs text-gray-500">Stock: {{ $product->stock }}</p>
                                    </div>
                                    <button type="button" onclick="addProductToOrder({{ $product->id }})"
                                        class="ml-2 px-3 py-1 bg-blue-600 text-white text-sm rounded hover:bg-blue-700">
                                        <i class="fas fa-plus"></i> Add
                                    </button>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        @if($products->isEmpty())
                        <div class="text-center py-8">
                            <i class="fas fa-box-open text-4xl text-gray-300 mb-4"></i>
                            <p class="text-gray-600">No products available for ordering.</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white shadow rounded-lg sticky top-6">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">Order Summary</h3>
                    </div>

                    <form action="{{ route('orders.store') }}" method="POST" id="orderForm">
                        @csrf

                        <div class="p-6">
                            <!-- Selected Products -->
                            <div id="selectedProducts" class="mb-6">
                                <h4 class="font-medium text-gray-900 mb-3">Selected Items</h4>
                                <div id="noProductsMessage" class="text-center py-4 border border-gray-200 rounded-lg">
                                    <i class="fas fa-shopping-cart text-2xl text-gray-300 mb-2"></i>
                                    <p class="text-gray-500">No products selected</p>
                                </div>
                                <div id="productsList" class="space-y-3 hidden"></div>
                            </div>

                            <!-- Shipping Address -->
                            <div class="mb-6">
                                <label for="shipping_address" class="block text-sm font-medium text-gray-700 mb-2">
                                    Shipping Address *
                                </label>
                                <textarea name="shipping_address" id="shipping_address" rows="3" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                                    placeholder="Enter complete shipping address">{{ old('shipping_address', auth()->user()->address) }}</textarea>
                            </div>

                            <!-- Billing Address -->
                            <div class="mb-6">
                                <label for="billing_address" class="block text-sm font-medium text-gray-700 mb-2">
                                    Billing Address (Optional)
                                </label>
                                <textarea name="billing_address" id="billing_address" rows="2"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                                    placeholder="Enter billing address (if different)">{{ old('billing_address', auth()->user()->address) }}</textarea>
                            </div>

                            <!-- Order Total -->
                            <div class="border-t pt-4 mb-6">
                                <div class="flex justify-between mb-2">
                                    <span class="text-gray-600">Subtotal</span>
                                    <span id="subtotal" class="font-medium">৳0.00</span>
                                </div>
                                <div class="flex justify-between mb-2">
                                    <span class="text-gray-600">Shipping</span>
                                    <span class="font-medium">৳0.00</span>
                                </div>
                                <div class="flex justify-between text-lg font-bold border-t pt-2">
                                    <span>Total</span>
                                    <span id="total">৳0.00</span>
                                </div>
                            </div>

                            <!-- Hidden Input for Items -->
                            <input type="hidden" name="items" id="orderItems" value="[]">

                            <!-- Submit Button -->
                            <button type="submit" id="submitOrder" disabled
                                class="w-full bg-blue-600 text-white py-3 px-4 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed">
                                <i class="fas fa-shopping-cart mr-2"></i> Place Order
                            </button>

                            <p class="text-xs text-gray-500 text-center mt-2">
                                You'll be redirected to payment after order confirmation
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Order data
let orderItems = [];

// Get products data from data attributes
function getProductData(productId) {
    const element = document.querySelector(`[data-product-id="${productId}"]`);
    if (element) {
        return {
            id: parseInt(element.getAttribute('data-product-id')),
            name: element.getAttribute('data-product-name'),
            price: parseFloat(element.getAttribute('data-product-price')),
            stock: parseInt(element.getAttribute('data-product-stock'))
        };
    }
    return null;
}

// Add product to order
function addProductToOrder(productId) {
    const product = getProductData(productId);

    if (!product) return;

    // Check if product already in order
    const existingItem = orderItems.find(item => item.product_id == productId);

    if (existingItem) {
        if (existingItem.quantity < product.stock) {
            existingItem.quantity++;
        } else {
            alert(`Maximum stock reached for ${product.name}. Available: ${product.stock}`);
            return;
        }
    } else {
        orderItems.push({
            product_id: productId,
            quantity: 1,
            price: product.price,
            name: product.name,
            stock: product.stock
        });
    }

    renderOrderItems();
    updateOrderSummary();
}

// Remove product from order
function removeProduct(productId) {
    orderItems = orderItems.filter(item => item.product_id != productId);
    renderOrderItems();
    updateOrderSummary();
}

// Update product quantity
function updateQuantity(productId, quantity) {
    const item = orderItems.find(item => item.product_id == productId);

    if (item) {
        if (quantity <= 0) {
            removeProduct(productId);
        } else if (quantity <= item.stock) {
            item.quantity = quantity;
            renderOrderItems();
            updateOrderSummary();
        } else {
            alert(`Maximum stock reached for ${item.name}. Available: ${item.stock}`);
        }
    }
}

// Render order items
function renderOrderItems() {
    const productsList = document.getElementById('productsList');
    const noProductsMessage = document.getElementById('noProductsMessage');

    if (orderItems.length === 0) {
        productsList.classList.add('hidden');
        noProductsMessage.classList.remove('hidden');
        return;
    }

    noProductsMessage.classList.add('hidden');
    productsList.classList.remove('hidden');

    let html = '';

    orderItems.forEach(item => {
        html += `
        <div class="flex items-center justify-between p-3 bg-gray-50 rounded">
            <div class="flex-1">
                <h5 class="font-medium text-gray-900">${item.name}</h5>
                <p class="text-sm text-gray-600">৳${item.price.toFixed(2)} each</p>
            </div>
            
            <div class="flex items-center space-x-3">
                <div class="flex items-center border border-gray-300 rounded">
                    <button type="button" 
                            onclick="updateQuantity(${item.product_id}, ${item.quantity - 1})"
                            class="w-8 h-8 flex items-center justify-center hover:bg-gray-100">
                        <i class="fas fa-minus text-gray-600"></i>
                    </button>
                    <input type="number" 
                           value="${item.quantity}" 
                           min="1" 
                           max="${item.stock}"
                           onchange="updateQuantity(${item.product_id}, parseInt(this.value))"
                           class="w-12 h-8 text-center border-x border-gray-300">
                    <button type="button" 
                            onclick="updateQuantity(${item.product_id}, ${item.quantity + 1})"
                            class="w-8 h-8 flex items-center justify-center hover:bg-gray-100">
                        <i class="fas fa-plus text-gray-600"></i>
                    </button>
                </div>
                
                <span class="font-medium w-20 text-right">৳${(item.price * item.quantity).toFixed(2)}</span>
                
                <button type="button" 
                        onclick="removeProduct(${item.product_id})"
                        class="text-red-500 hover:text-red-700">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
        `;
    });

    productsList.innerHTML = html;
}

// Update order summary
function updateOrderSummary() {
    let subtotal = 0;

    orderItems.forEach(item => {
        subtotal += item.price * item.quantity;
    });

    document.getElementById('subtotal').textContent = '৳' + subtotal.toFixed(2);
    document.getElementById('total').textContent = '৳' + subtotal.toFixed(2);

    // Update hidden input - Laravel expects array of objects with product_id and quantity
    const formattedItems = orderItems.map(item => ({
        product_id: item.product_id,
        quantity: item.quantity
    }));

    document.getElementById('orderItems').value = JSON.stringify(formattedItems);

    // Enable/disable submit button
    document.getElementById('submitOrder').disabled = orderItems.length === 0;
}

// Product search
document.getElementById('productSearch').addEventListener('input', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    const productElements = document.querySelectorAll('#productSelection > div');

    productElements.forEach(element => {
        const productName = element.getAttribute('data-product-name').toLowerCase();
        if (productName.includes(searchTerm)) {
            element.style.display = 'block';
        } else {
            element.style.display = 'none';
        }
    });
});

// Form validation and submission
document.getElementById('orderForm').addEventListener('submit', function(e) {
    e.preventDefault(); // Prevent default form submission

    if (orderItems.length === 0) {
        alert('Please add at least one product to your order.');
        return;
    }

    // Validate stock
    let stockError = '';
    orderItems.forEach(item => {
        const product = getProductData(item.product_id);
        if (product && item.quantity > product.stock) {
            stockError += `\n${item.name}: Only ${product.stock} available`;
        }
    });

    if (stockError) {
        alert('Insufficient stock:' + stockError);
        return;
    }

    // Create FormData
    const formData = new FormData(this);

    // Add items as array
    orderItems.forEach((item, index) => {
        formData.append(`items[${index}][product_id]`, item.product_id);
        formData.append(`items[${index}][quantity]`, item.quantity);
    });

    // Show loading state
    const submitButton = document.getElementById('submitOrder');
    const originalText = submitButton.innerHTML;
    submitButton.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Processing...';
    submitButton.disabled = true;

    // Submit form via fetch
    fetch(this.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            }
        })
        .then(response => {
            if (response.redirected) {
                // Redirect to success page
                window.location.href = response.url;
            } else if (response.status === 422) {
                // Validation error
                return response.json().then(data => {
                    throw new Error(data.message || 'Validation failed');
                });
            } else if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            if (data && data.redirect) {
                window.location.href = data.redirect;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error: ' + error.message);
            submitButton.innerHTML = originalText;
            submitButton.disabled = false;
        });
});
</script>
@endpush