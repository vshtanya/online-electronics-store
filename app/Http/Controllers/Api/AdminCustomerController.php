<?php

namespace App\Http\Controllers\Api;

use App\Models\Order;

class AdminCustomerController
{
    public function index()
    {
        $customers = Order::orderBy('created_at')
            ->orderBy('id')
            ->get()
            ->groupBy('email')
            ->values()
            ->map(function ($orders, $index) {
                $first = $orders->first();

                return [
                    'id' => $index + 1,
                    'name' => $first->first_name . ' ' . $first->last_name,
                    'email' => $first->email,
                    'phone' => $first->phone,
                    'orders' => $orders->count(),
                    'totalSpent' => $orders->where('status', '!=', 'cancelled')->sum('total_price'),
                    'registered' => $first->created_at->format('d.m.Y'),
                ];
            });

        return response()->json($customers);
    }
}
