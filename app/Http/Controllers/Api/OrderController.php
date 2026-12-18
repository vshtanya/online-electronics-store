<?php

namespace App\Http\Controllers\Api;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Http\Resources\OrderResource;
use App\Rules\BelarusPhone;
use App\Rules\RealEmail;

class OrderController
{
    public function store(Request $request)
    {
        $request->merge(['phone' => BelarusPhone::normalize($request->input('phone'))]);
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'phone' => ['required', new BelarusPhone],
            'email' => ['required', new RealEmail, 'max:255'],
            'address' => 'required|string|max:500',
            'items' => 'required|array',
            'items.*.name' => 'required|string',
            'items.*.price' => 'required|numeric',
            'items.*.quantity' => 'required|numeric|min:1',
        ]);

        $totalPrice = 0;
        foreach ($validated['items'] as $item) {
            $totalPrice += $item['price'] * $item['quantity'];
        }

        $order = Order::create([
            'user_id' => $request->user('sanctum')?->id,
            'status' => 'processing',
            'total_price' => $totalPrice,
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'address' => $validated['address'],
        ]);

        foreach ($validated['items'] as $item) {
    $product = \App\Models\Product::where('name', $item['name'])->first();

    if (!$product) {
        $order->delete();
        return response()->json([
            'message' => 'Товар не найден: ' . $item['name'],
        ], 422);
    }

    OrderItem::create([
        'order_id'   => $order->id,
        'product_id' => $product->id,
        'quantity'   => $item['quantity'],
        'price'      => $item['price'],
    ]);
}

        $this->notifyTelegram($order, $validated['items']);

        return response()->json(['message' => 'Заказ успешно оформлен', 'order' => $order], 201);
    }

    public function index(Request $request)
{
    $orders = Order::with('items.product.category')
        ->where('user_id', $request->user()->id)
        ->latest()
        ->latest('id')
        ->get();

    return OrderResource::collection($orders);
}

    private function notifyTelegram(Order $order, array $items): void
    {
        $token = config('services.telegram.token');
        $chatId = config('services.telegram.chat_id');

        if (!$token || !$chatId) {
            return;
        }

        try {
            $itemsList = collect($items)->map(function ($item) {
                $sum = $item['price'] * $item['quantity'];
                return '➡️ ' . e($item['name']) . ": {$item['quantity']} шт. × {$item['price']} BYN = {$sum} BYN";
            })->implode("\n");

            $now = now()->timezone('Europe/Minsk');
            $date = $now->format('d.m.Y');
            $time = $now->format('H:i');

            $text = "🛒 <b>Новый заказ!</b>\n"
                . "📅 <b>{$date}</b> в <b>{$time}</b>\n\n"
                . '<b>Имя:</b> ' . e($order->first_name) . ' ' . e($order->last_name) . "\n"
                . '<b>Телефон:</b> ' . e($order->phone) . "\n"
                . '<b>Почта:</b> ' . e($order->email) . "\n"
                . '<b>Адрес:</b> ' . e($order->address) . "\n\n"
                . "<b>Товары:</b>\n{$itemsList}\n\n"
                . "<b>Итого:</b> {$order->total_price} BYN";

            $response = Http::timeout(5)->post("https://api.telegram.org/bot{$token}/sendMessage", [
                'chat_id' => $chatId,
                'text' => $text,
                'parse_mode' => 'HTML',
            ]);

            if ($response->failed()) {
                \Log::warning('Telegram error: ' . $response->body());
            }
        } catch (\Throwable $e) {
            report($e);
        }
    }
}