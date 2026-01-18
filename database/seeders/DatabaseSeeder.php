<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create Admin User
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'phone' => '01234567890',
            'address' => 'Dhaka, Bangladesh',
        ]);

        // Create Regular User
        User::create([
            'name' => 'John Doe',
            'email' => 'user@example.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
            'phone' => '01712345678',
            'address' => 'Chittagong, Bangladesh',
        ]);

        // Create Products
        $products = [
            [
                'name' => 'Smartphone X',
                'description' => 'Latest smartphone with advanced features',
                'price' => 25000.00,
                'stock' => 50,
                'image' => null,
                'status' => true,
            ],
            [
                'name' => 'Laptop Pro',
                'description' => 'High-performance laptop for professionals',
                'price' => 85000.00,
                'stock' => 20,
                'image' => null,
                'status' => true,
            ],
            [
                'name' => 'Wireless Headphones',
                'description' => 'Noise-cancelling wireless headphones',
                'price' => 4500.00,
                'stock' => 100,
                'image' => null,
                'status' => true,
            ],
            [
                'name' => 'Smart Watch',
                'description' => 'Fitness tracker with heart rate monitor',
                'price' => 6000.00,
                'stock' => 75,
                'image' => null,
                'status' => true,
            ],
            [
                'name' => 'Tablet Mini',
                'description' => 'Compact tablet for entertainment',
                'price' => 18000.00,
                'stock' => 30,
                'image' => null,
                'status' => true,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }

        // Create sample orders
        $user = User::where('email', 'user@example.com')->first();
        
        $order1 = Order::create([
            'user_id' => $user->id,
            'total_amount' => 29500.00,
            'status' => 'completed',
            'shipping_address' => $user->address,
            'billing_address' => $user->address,
            'payment_method' => 'bkash',
            'payment_status' => 'paid',
            'transaction_id' => 'TXN-' . strtoupper(uniqid()),
        ]);

        OrderItem::create([
            'order_id' => $order1->id,
            'product_id' => 1, // Smartphone X
            'quantity' => 1,
            'price' => 25000.00,
            'subtotal' => 25000.00,
        ]);

        OrderItem::create([
            'order_id' => $order1->id,
            'product_id' => 3, // Wireless Headphones
            'quantity' => 1,
            'price' => 4500.00,
            'subtotal' => 4500.00,
        ]);
    }
}