<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status', 'all');
        return view('orders.index', compact('status'));
    }

    public function getData(Request $request)
    {
        $query = Order::latest();

        // Filter by status if provided
        if ($request->has('status') && $request->status != 'all') {
            $query->where('status', $request->status);
        }

        $orders = $query->get();
        return response()->json(['data' => $orders]);
    }

    public function store(Request $request)
    {
        /*
        Payload structure:
        {
            customer_name, customer_phone, customer_address, shipping_method, shipping_cost,
            items: [ {id, name, size, quantity, price}, ... ]
        }
        */

        $validated = $request->validate([
            'customer_name' => 'required',
            'customer_phone' => 'required',
            'customer_address' => 'required',
            'shipping_method' => 'required',
            'shipping_cost' => 'required|numeric',
            'items' => 'required|array|min:1'
        ]);

        try {
            DB::beginTransaction();

            $subtotal = 0;
            foreach ($request->items as $item) {
                $subtotal += $item['price'] * $item['qty'];
            }
            $total = $subtotal + $request->shipping_cost;

            $order = Order::create([
                'customer_name' => $request->customer_name,
                'customer_phone' => $request->customer_phone,
                'customer_address' => $request->customer_address,
                'shipping_method' => $request->shipping_method,
                'shipping_cost' => $request->shipping_cost,
                'subtotal' => $subtotal,
                'total_amount' => $total,
                'status' => 'pending'
            ]);

            foreach ($request->items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['id'],
                    'product_name' => $item['name'],
                    'size' => $item['size'],
                    'quantity' => $item['qty'],
                    'price' => $item['price']
                ]);
            }

            DB::commit();
            return response()->json(['success' => true, 'order_id' => $order->id]);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function updateStatus(Request $request, $id)
    {
        $order = Order::find($id);
        $order->update(['status' => $request->status]);
        return response()->json(['success' => 'Status updated']);
    }

    public function destroy($id)
    {
        Order::destroy($id);
        return response()->json(['success' => 'Order deleted']);
    }

    public function invoice($id)
    {
        $order = Order::with('items')->findOrFail($id);
        return view('orders.invoice', compact('order'));
    }
}
