<?php

namespace App\Http\Controllers\Api;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class OrderController
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'phone' => 'required|string|max:50',
            'email' => 'required|email|max:255',
            'address' => 'required|string|max:500',
        ]);

        $user = $request->user();
        $cartItems = Cart::with('product')->where('user_id', $user->id)->get();

        if ($cartItems->isEmpty()) {
            return response()->json(['message' => 'Корзина пуста'], 400);
        }

        $totalPrice = 0;
        foreach ($cartItems as $item) {
            $price = (int) filter_var($item->product->price, FILTER_SANITIZE_NUMBER_INT);
            $totalPrice += $price * $item->quantity;
        }

        $order = Order::create([
            'user_id' => $user->id,
            'status' => 'pending',
            'total_price' => $totalPrice,
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'address' => $validated['address'],
        ]);

        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'price' => (int) filter_var($item->product->price, FILTER_SANITIZE_NUMBER_INT),
            ]);
        }

        Cart::where('user_id', $user->id)->delete();

        $this->notifyTelegram($order, $cartItems);

        return response()->json(['message' => 'Заказ успешно оформлен', 'order' => $order], 201);
    }

    public function index(Request $request)
    {
        $orders = Order::with('items.product')->where('user_id', $request->user()->id)->get();

        return response()->json($orders);
    }

    private function notifyTelegram(Order $order, $cartItems): void
    {
        $token = config('services.telegram.token');
        $chatId = config('services.telegram.chat_id');

        if (!$token || !$chatId) {
            return;
        }

        try {
            $itemsList = $cartItems->map(function ($item) {
                $price = (int) filter_var($item->product->price, FILTER_SANITIZE_NUMBER_INT);
                $sum = $price * $item->quantity;

                return '➡️ ' . e($item->product->name) . ": {$item->quantity} шт. × {$price} BYN = {$sum} BYN";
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

            Http::timeout(5)->post("https://api.telegram.org/bot{$token}/sendMessage", [
                'chat_id' => $chatId,
                'text' => $text,
                'parse_mode' => 'HTML',
            ]);
        } catch (\Throwable $e) {
            report($e);
        }
    }
}