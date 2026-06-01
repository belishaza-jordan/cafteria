<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePaymentRequest;
use App\Models\Payment;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function create(Order $order)
    {
        $this->authorize('view', $order);
        
        if ($order->payment) {
            return redirect()->route('orders.show', $order)->with('info', 'Payment already recorded');
        }

        return view('payments.create', compact('order'));
    }

    public function store(StorePaymentRequest $request)
    {
        $order = Order::findOrFail($request->order_id);
        $this->authorize('view', $order);

        if ($order->payment) {
            return back()->with('error', 'Payment already recorded');
        }

        Payment::create([
            'order_id' => $order->id,
            'amount' => $request->amount,
            'payment_method' => $request->payment_method,
            'payment_date' => now(),
            'status' => 'completed',
        ]);

        $order->update(['status' => 'preparing']);

        return redirect()->route('orders.show', $order)->with('success', 'Payment recorded successfully');
    }

    public function receipt(Order $order)
    {
        $this->authorize('view', $order);
        
        if (!$order->payment) {
            return back()->with('error', 'No payment found');
        }

        return view('payments.receipt', compact('order'));
    }

    public function history()
    {
        $payments = Payment::whereHas('order', function ($query) {
            $query->where('user_id', auth()->id());
        })->with('order')->latest()->paginate(10);

        return view('payments.history', compact('payments'));
    }
}
