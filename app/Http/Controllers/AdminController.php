<?php

namespace App\Http\Controllers;

use App\Models\Food;
use App\Models\Order;
use App\Models\User;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function index()
    {
        $totalOrders = Order::count();
        $totalRevenue = Payment::sum('amount');
        $totalCustomers = User::where('role', 'customer')->count();
        $totalFoods = Food::count();
        
        $lowStockFoods = Food::where('quantity', '<=', 10)->get();
        
        $salesData = Order::where('created_at', '>=', now()->subDays(7))
            ->selectRaw('DATE(created_at) as date, SUM(total_price) as total')
            ->groupBy('date')
            ->pluck('total', 'date');
        
        $topFoods = DB::table('order_items')
            ->join('foods', 'order_items.food_id', '=', 'foods.id')
            ->selectRaw('foods.id, foods.name, COUNT(order_items.id) as total_orders, SUM(order_items.quantity) as total_quantity')
            ->groupBy('foods.id', 'foods.name')
            ->orderByDesc('total_quantity')
            ->limit(5)
            ->get();
        
        return view('admin.dashboard', [
            'totalOrders' => $totalOrders,
            'totalRevenue' => $totalRevenue,
            'totalCustomers' => $totalCustomers,
            'totalFoods' => $totalFoods,
            'lowStockFoods' => $lowStockFoods,
            'salesData' => $salesData,
            'topFoods' => $topFoods,
        ]);
    }

    public function orders()
    {
        $orders = Order::with('user', 'items')->latest()->paginate(15);
        return view('admin.orders.index', compact('orders'));
    }

    public function updateOrderStatus(Order $order, $status)
    {
        if (!in_array($status, ['pending', 'preparing', 'ready', 'completed'])) {
            return back()->with('error', 'Invalid status');
        }

        $order->update(['status' => $status]);
        return back()->with('success', 'Order status updated');
    }
}
