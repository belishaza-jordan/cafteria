<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Food;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = auth()->user()->orders()->with('items')->latest()->paginate(10);
        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $foods = Food::all();
        return view('orders.create', compact('foods'));
    }

    public function store(StoreOrderRequest $request)
    {
        return DB::transaction(function () use ($request) {
            $items = $request->validated()['items'];
            $totalPrice = 0;

            foreach ($items as $item) {
                $food = Food::findOrFail($item['food_id']);
                if ($food->quantity < $item['quantity']) {
                    return back()->with('error', "Not enough stock for {$food->name}");
                }
                $totalPrice += $food->price * $item['quantity'];
            }

            $order = Order::create([
                'user_id' => auth()->id(),
                'total_price' => $totalPrice,
                'status' => 'pending',
            ]);

            foreach ($items as $item) {
                $food = Food::findOrFail($item['food_id']);
                
                OrderItem::create([
                    'order_id' => $order->id,
                    'food_id' => $food->id,
                    'quantity' => $item['quantity'],
                    'price' => $food->price,
                ]);

                $food->decrement('quantity', $item['quantity']);
            }

            return redirect()->route('orders.show', $order)->with('success', 'Order created successfully');
        });
    }

    public function show(Order $order)
    {
        $this->authorize('view', $order);
        $order->load('items.food', 'payment');
        return view('orders.show', compact('order'));
    }

    public function cancel(Order $order)
    {
        $this->authorize('view', $order);

        if ($order->status === 'completed') {
            return back()->with('error', 'Cannot cancel a completed order');
        }

        DB::transaction(function () use ($order) {
            foreach ($order->items as $item) {
                $item->food->increment('quantity', $item->quantity);
            }

            $order->delete();
        });

        return redirect()->route('orders.index')->with('success', 'Order cancelled');
    }
}
