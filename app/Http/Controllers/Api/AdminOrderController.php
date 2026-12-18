<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\OrderResource;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminOrderController
{
    public function index()
    {
        $orders = Order::with('items.product.category')
            ->latest()
            ->latest('id')
            ->get();

        return OrderResource::collection($orders);
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'status' => 'required|in:processing,shipped,delivered,cancelled',
        ]);

        $order = Order::with('items.product')->findOrFail($id);

        DB::transaction(function () use ($order, $data) {
            if ($data['status'] === 'delivered' && $order->status !== 'delivered') {
                foreach ($order->items as $item) {
                    if ($item->product) {
                        $item->product->update([
                            'stock' => max(0, $item->product->stock - $item->quantity),
                            'sold' => $item->product->sold + $item->quantity,
                        ]);
                    }
                }
            }

            $order->update(['status' => $data['status']]);
        });

        return new OrderResource($order->fresh('items.product.category'));
    }

    public function destroy($id)
    {
        Order::findOrFail($id)->delete();

        return response()->json(['message' => 'Заказ удалён']);
    }
}
