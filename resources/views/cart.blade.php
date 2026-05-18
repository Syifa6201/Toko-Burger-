@extends('layout')

@section('content')

<style>
    .cart-section {
        padding: 40px;
        min-height: 100vh;
        background: #fff8f0;
    }

    .cart-section h1 {
        font-size: 32px;
        color: #222;
        margin-bottom: 30px;
    }

    .cart-table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    }

    .cart-table th {
        background: #ff6b00;
        color: white;
        padding: 18px;
        text-align: left;
    }

    .cart-table td {
        padding: 18px;
        border-bottom: 1px solid #eee;
        vertical-align: middle;
    }

    .cart-img {
        width: 80px;
        height: 80px;
        object-fit: cover;
        border-radius: 15px;
    }

    .price {
        color: #ff6b00;
        font-weight: bold;
    }

    .qty-btn {
        background: #ff6b00;
        color: white;
        border: none;
        padding: 8px 13px;
        border-radius: 8px;
        font-weight: bold;
        cursor: pointer;
    }

    .qty-text {
        margin: 0 12px;
        font-weight: bold;
    }

    .cart-actions {
        margin-top: 25px;
        display: flex;
        gap: 10px;
        justify-content: flex-end;
    }

    .cart-btn {
        background: #ff6b00;
        color: white;
        padding: 12px 20px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: bold;
        border: none;
        cursor: pointer;
    }

    .cancel-btn {
        background: #e74c3c;
    }

    .empty-cart {
        background: white;
        padding: 40px;
        border-radius: 20px;
        text-align: center;
        color: #777;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    }
</style>

<section class="cart-section">

    <h1>Keranjang Belanja 🛒</h1>

    @if(count($cart) > 0)

        @php
            $total = 0;
        @endphp

        <table class="cart-table">
            <thead>
                <tr>
                    <th>Gambar</th>
                    <th>Menu</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                </tr>
            </thead>

            <tbody>
                @foreach($cart as $item)

                    @php
                        $subtotal = $item['price'] * $item['quantity'];
                        $total += $subtotal;
                    @endphp

                    <tr>
                        <td>
                            <img src="{{ asset('images/' . $item['image']) }}" class="cart-img">
                        </td>

                        <td>
                            <strong>{{ $item['name'] }}</strong>
                        </td>

                        <td class="price">
                            Rp {{ number_format($item['price'], 0, ',', '.') }}
                        </td>

                        <td>
                            <form action="{{ route('cart.add', $item['id']) }}" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="qty-btn">+</button>
                            </form>

                            <span class="qty-text">
                                {{ $item['quantity'] }}
                            </span>

                            <form action="{{ route('cart.add', $item['id']) }}" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="qty-btn">-</button>
                            </form>
                        </td>

                        <td class="price">
                            Rp {{ number_format($subtotal, 0, ',', '.') }}
                        </td>
                    </tr>

                @endforeach
            </tbody>
        </table>

        <h2 style="text-align:right; margin-top:25px;">
            Total: Rp {{ number_format($total, 0, ',', '.') }}
        </h2>

        <a href="/menu" class="cart-btn">
            Tambah Produk
        </a>
        <div class="cart-actions">
            <form action="{{ route('cart.cancel') }}" method="POST">
                @csrf
                <button type="submit" class="cart-btn cancel-btn">
                    Batalkan Pesanan
                </button>
            </form>

            <a href="/payment" class="cart-btn">
                Lanjut Pembayaran
            </a>
        </div>

    @else

        <div class="empty-cart">
            <h3>Keranjang masih kosong</h3>
            <p>Silakan pilih menu burger terlebih dahulu.</p>
            <br>
            <a href="/menu" class="cart-btn">
                Lihat Menu
            </a>
        </div>

    @endif

</section>

@endsection