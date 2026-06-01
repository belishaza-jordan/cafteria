<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(): RedirectResponse
    {
        $user = auth()->user();

        return match (true) {
            $user->isAdmin() => redirect()->route('admin.dashboard'),
            $user->isCashier() => redirect()->route('cashier.dashboard'),
            default => redirect()->route('customer.dashboard'),
        };
    }

    public function cashierDashboard(): View
    {
        $totalPayments = Payment::sum('amount');
        $todaySales = Payment::where('created_at', '>=', now()->startOfDay())->sum('amount');
        $pendingOrders = Order::where('status', 'pending')->count();
        $paymentMethods = Payment::distinct('payment_method')->count();

        $ordersToProcess = Order::where('status', 'pending')
            ->with(['user', 'items', 'payment'])
            ->latest()
            ->limit(10)
            ->get();

        $paymentBreakdown = DB::table('payments')
            ->selectRaw('payment_method, SUM(amount) as total')
            ->groupBy('payment_method')
            ->get()
            ->pluck('total', 'payment_method')
            ->toArray();

        return view('dashboards.cashier', compact('totalPayments', 'todaySales', 'pendingOrders', 'paymentMethods', 'ordersToProcess', 'paymentBreakdown'));
    }

    public function customerDashboard(): View
    {
        $user = auth()->user();
        $totalOrders = $user->orders()->count();
        $totalSpent = $user->orders()->join('payments', 'orders.id', '=', 'payments.order_id')
            ->sum('payments.amount');
        $pendingOrders = $user->orders()->where('status', 'pending')->count();
        $completedOrders = $user->orders()->where('status', 'completed')->count();

        $recentOrders = $user->orders()->with('items')->latest()->limit(5)->get();

        // User's favorite items (most ordered)
        $favoriteItems = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('foods', 'order_items.food_id', '=', 'foods.id')
            ->where('orders.user_id', $user->id)
            ->selectRaw('foods.id, foods.name, foods.price, COUNT(order_items.id) as order_count')
            ->groupBy('foods.id', 'foods.name', 'foods.price')
            ->orderByDesc('order_count')
            ->limit(3)
            ->get();

        return view('dashboards.customer', compact('totalOrders', 'totalSpent', 'pendingOrders', 'completedOrders', 'recentOrders', 'favoriteItems'));
    }
}
