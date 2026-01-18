<?php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    // Main dashboard - redirects based on role
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            return $this->adminDashboard();
        } else {
            return $this->userDashboard();
        }
    }

    // Admin Dashboard
    public function adminDashboard()
    {
        $stats = [
            'total_users'     => User::where('role', 'user')->count(),
            'total_products'  => Product::count(),
            'total_orders'    => Order::count(),
            'total_revenue'   => Order::where('payment_status', 'paid')->sum('total_amount'),
            'pending_orders'  => Order::where('status', 'pending')->count(),
            'active_products' => Product::where('status', true)->count(),
        ];

        $recent_orders = Order::with('user')
            ->latest()
            ->take(10)
            ->get();

        $recent_users = User::where('role', 'user')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.admin', compact('stats', 'recent_orders', 'recent_users'));
    }

    // User Dashboard
    public function userDashboard()
    {
        $user = Auth::user();

        $stats = [
            'total_orders'     => Order::where('user_id', $user->id)->count(),
            'pending_orders'   => Order::where('user_id', $user->id)
                ->where('status', 'pending')
                ->count(),
            'completed_orders' => Order::where('user_id', $user->id)
                ->where('status', 'completed')
                ->count(),
            'total_spent'      => Order::where('user_id', $user->id)
                ->where('payment_status', 'paid')
                ->sum('total_amount'),
        ];

        $recent_orders = Order::where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        $featured_products = Product::where('status', true)
            ->where('stock', '>', 0)
            ->latest()
            ->take(4)
            ->get();

        return view('dashboard.user', compact('user', 'stats', 'recent_orders', 'featured_products'));
    }
}
