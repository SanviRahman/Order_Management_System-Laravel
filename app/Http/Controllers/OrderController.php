<?php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    // Laravel 11 এ constructor এ middleware apply করা যায় না
    // Middleware apply করতে হবে routes file এ

    // Display orders (admin sees all, user sees theirs)
    public function index()
    {
        if (Auth::user()->role === 'admin') {
            $orders = Order::with('user')
                ->latest()
                ->paginate(15);
        } else {
            $orders = Order::where('user_id', Auth::id())
                ->latest()
                ->paginate(15);
        }

        return view('orders.index', compact('orders'));
    }

    // Show create order form
    public function create()
    {
        $products = Product::where('status', true)
            ->where('stock', '>', 0)
            ->get();

        return view('orders.create', compact('products'));
    }

    // Store new order
    public function store(Request $request)
    {
        $request->validate([
            'items'              => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity'   => 'required|integer|min:1',
            'shipping_address'   => 'required|string|min:10',
            'billing_address'    => 'nullable|string',
        ]);

        // Calculate total and validate stock
        $total      = 0;
        $orderItems = [];

        foreach ($request->items as $item) {
            $product = Product::findOrFail($item['product_id']);

            if ($product->stock < $item['quantity']) {
                return back()->with('error', "Insufficient stock for {$product->name}. Available: {$product->stock}");
            }

            $subtotal = $product->price * $item['quantity'];
            $total    += $subtotal;

            $orderItems[] = [
                'product_id' => $product->id,
                'quantity'   => $item['quantity'],
                'price'      => $product->price,
                'subtotal'   => $subtotal,
            ];
        }

        // Create order
        $order = Order::create([
            'user_id'          => Auth::id(),
            'total_amount'     => $total,
            'shipping_address' => $request->shipping_address,
            'billing_address'  => $request->billing_address ?? $request->shipping_address,
            'status'           => 'pending',
            'payment_status'   => 'unpaid',
        ]);

        // Create order items and update stock
        foreach ($orderItems as $item) {
            $order->items()->create($item);

            // Reduce product stock
            $product = Product::find($item['product_id']);
            $product->decrement('stock', $item['quantity']);
        }

        return redirect()->route('orders.show', $order)
            ->with('success', 'Order created successfully! Please proceed to payment.');
    }

    // Show order details
    public function show(Order $order)
    {
        // Authorization check
        if ($order->user_id !== Auth::id() && Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized access.');
        }

        $order->load(['items.product', 'payment']);

        return view('orders.show', compact('order'));
    }

    // Update order (admin only for status updates)
    public function update(Request $request, Order $order)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Only admin can update orders.');
        }

        $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled',
        ]);

        $order->update(['status' => $request->status]);

        return back()->with('success', 'Order status updated successfully!');
    }

    // Delete order (admin only)
    public function destroy(Order $order)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Only admin can delete orders.');
        }

        // Restore product stock
        foreach ($order->items as $item) {
            $product = Product::find($item->product_id);
            if ($product) {
                $product->increment('stock', $item->quantity);
            }
        }

        $order->delete();

        return redirect()->route('orders.index')
            ->with('success', 'Order deleted successfully!');
    }

    // User specific orders
    public function myOrders()
    {
        // User middleware check manually
        if (Auth::user()->role !== 'user') {
            abort(403, 'User access only.');
        }

        $orders = Order::where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('orders.my', compact('orders'));
    }

    // Initiate payment
    public function initiatePayment(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        if ($order->payment_status === 'paid') {
            return back()->with('error', 'This order is already paid.');
        }

        return view('orders.payment', compact('order'));
    }

    // Process payment
    public function processPayment(Request $request, Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        $request->validate([
            'payment_method' => 'required|in:cash,bkash,nagad,card',
        ]);

        if ($request->payment_method === 'cash') {
            // Cash on delivery
            $order->update([
                'payment_method' => 'cash',
                'payment_status' => 'pending',
                'status'         => 'processing',
            ]);

            return redirect()->route('orders.show', $order)
                ->with('success', 'Order confirmed! You will pay on delivery.');
        } else {
            // Online payment simulation
            $transactionId = 'TXN-' . strtoupper(Str::random(10));

            // Create payment record
            Payment::create([
                'order_id'        => $order->id,
                'transaction_id'  => $transactionId,
                'amount'          => $order->total_amount,
                'payment_method'  => $request->payment_method,
                'status'          => 'pending',
                'payment_details' => [
                    'method'       => $request->payment_method,
                    'user_id'      => Auth::id(),
                    'order_number' => $order->order_number,
                ],
            ]);

            // For demo - simulate payment gateway
            return view('orders.payment-gateway', [
                'order'          => $order,
                'transaction_id' => $transactionId,
                'payment_method' => $request->payment_method,
            ]);
        }
    }

    // Payment callback (simulated)
    public function paymentCallback(Request $request)
    {
        $request->validate([
            'transaction_id' => 'required',
            'status'         => 'required|in:success,failed',
        ]);

        $payment = Payment::where('transaction_id', $request->transaction_id)->firstOrFail();
        $order   = $payment->order;

        if ($request->status === 'success') {
            $payment->update(['status' => 'completed']);
            $order->update([
                'payment_status' => 'paid',
                'payment_method' => $payment->payment_method,
                'transaction_id' => $request->transaction_id,
                'status'         => 'processing',
            ]);

            return redirect()->route('orders.show', $order->id)
                ->with('success', 'Payment successful! Your order is being processed.');
        } else {
            $payment->update(['status' => 'failed']);
            return redirect()->route('orders.show', $order->id)
                ->with('error', 'Payment failed. Please try again.');
        }
    }
}
