<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Burger;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Review;

class OrderController extends Controller
{
    public function cart()
    {
        $cart = session()->get('cart', []);
        return view('cart', compact('cart'));
    }

    public function addToCart($id)
    {
        $burger = Burger::findOrFail($id);

        if ($burger->stock <= 0) {
            return redirect()->back()->with('error', 'Stok habis');
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                'id' => $burger->id,
                'name' => $burger->name,
                'price' => $burger->price,
                'image' => $burger->image,
                'quantity' => 1
            ];
        }

        session()->put('cart', $cart);

        return redirect('/cart')->with('success', 'Menu berhasil ditambahkan');
    }

    public function reduceCart($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            if ($cart[$id]['quantity'] > 1) {
                $cart[$id]['quantity']--;
            } else {
                unset($cart[$id]);
            }
        }

        session()->put('cart', $cart);

        return redirect('/cart');
    }

    public function cancel()
    {
        session()->forget('cart');
        return redirect('/cart')->with('success', 'Pesanan dibatalkan');
    }

    public function payment()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect('/menu')->with('error', 'Keranjang masih kosong');
        }

        return view('payment', compact('cart'));
    }

    public function pay(Request $request)
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect('/menu')->with('error', 'Keranjang kosong');
        }

        foreach ($cart as $item) {
            $burger = Burger::find($item['id']);

            if (!$burger) {
                return redirect('/cart')->with('error', 'Burger tidak ditemukan');
            }

            if ($burger->stock < $item['quantity']) {
                return redirect('/cart')->with('error', 'Stok ' . $burger->name . ' tidak cukup');
            }
        }

        $total = 0;

        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        $proofName = null;

        if ($request->hasFile('payment_proof')) {
            $proofName = time() . '.' . $request->payment_proof->extension();

            $request->payment_proof->move(
                public_path('payment_proofs'),
                $proofName
            );
        }

        $order = Order::create([
            'user_id' => session('user_id'),
            'customer_name' => $request->customer_name,
            'payment_method' => $request->payment_method,
            'payment_proof' => $proofName,
            'request_note' => $request->request_note,
            'total' => $total,
            'total_price' => $total,
            'status' => 'Diproses'
        ]);

        foreach ($cart as $item) {
            $burger = Burger::find($item['id']);

            OrderItem::create([
                'order_id' => $order->id,
                'burger_id' => $item['id'],
                'burger_name' => $item['name'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
                'subtotal' => $item['price'] * $item['quantity']
            ]);

            $burger->stock -= $item['quantity'];
            $burger->save();
        }

        session()->forget('cart');

        return redirect('/orders')->with('success', 'Pembayaran berhasil');
    }

    public function orders()
    {
        $orders = Order::with(['items.burger', 'review'])
            ->where('user_id', session('user_id'))
            ->latest()
            ->get();

        return view('orders', compact('orders'));
    }

    public function review(Request $request, $id)
    {
        $order = Order::where('id', $id)
            ->where('user_id', session('user_id'))
            ->firstOrFail();

        if ($order->status != 'Selesai') {
            return redirect('/orders')->with('error', 'Review hanya bisa diberikan setelah pesanan selesai');
        }

    Review::updateOrCreate(
            ['order_id' => $order->id],
            [
                'user_id' => session('user_id'),
                'rating' => $request->rating,
                'comment' => $request->comment,
            ]
        );

        return redirect('/orders')->with('success', 'Review berhasil dikirim');
    }
}