@extends('layout')

@section('content')

<style>
    .orders-container {
        padding: 40px;
        min-height: 100vh;
        background: #fff8f0;
    }

    .orders-title {
        font-size: 32px;
        margin-bottom: 30px;
    }

    .order-card {
        background: white;
        padding: 25px;
        border-radius: 20px;
        margin-bottom: 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    }

    .status {
        display: inline-block;
        margin-top: 10px;
        padding: 8px 15px;
        border-radius: 20px;
        font-weight: bold;
    }

    .pending {
        background: #ffe8cc;
        color: #ff6b00;
    }

    .success {
        background: #d4edda;
        color: #28a745;
    }

    .cancelled {
        background: #f8d7da;
        color: #dc3545;
    }

</style>

<div class="orders-container">

    <h1 class="orders-title">
        Histori Pesanan 🍔
    </h1>

    @forelse($orders as $order)

    <div class="order-card">

        <h2>Order #{{ $order->id }}</h2>

        <p>
            Total:
            <strong>
                Rp {{ number_format($order->total_price) }}
            </strong>
        </p>

        @if($order->status == 'Selesai')
            <span class="status success">
                Selesai
            </span>
        @elseif($order->status == 'Dibatalkan')
            <span class="status cancelled">
                Dibatalkan
            </span>
        @else
            <span class="status pending">
                Diproses
            </span>
        @endif

        @if($order->status == 'Selesai')

            @if($order->review)
                <div style="margin-top:15px;">
                    <strong>Review Anda:</strong><br>
                    Rating: {{ $order->review->rating }} / 5<br>
                    Komentar: {{ $order->review->comment ?? '-' }}
                </div>
            @else
                <form action="{{ route('orders.review', $order->id) }}" method="POST" style="margin-top:15px;">
                    @csrf

                    <select name="rating" required style="padding:10px; border-radius:8px;">
                        <option value="">Pilih Rating</option>
                        <option value="5">⭐⭐⭐⭐⭐ - Sangat Puas</option>
                        <option value="4">⭐⭐⭐⭐ - Puas</option>
                        <option value="3">⭐⭐⭐ - Cukup</option>
                        <option value="2">⭐⭐ - Kurang</option>
                        <option value="1">⭐ - Buruk</option>
                    </select>

                    <textarea name="comment"
                            placeholder="Tulis review..."
                            rows="3"
                            style="width:100%; margin-top:10px; padding:10px; border-radius:8px;"></textarea>

                    <button type="submit" class="status success" style="border:none; cursor:pointer; margin-top:10px;">
                        Kirim Review
                    </button>
                </form>
            @endif

        @endif

    </div>

    @empty

    <p>Belum ada pesanan.</p>

    @endforelse

</div>

@endsection