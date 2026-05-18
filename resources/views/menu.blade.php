@extends('layout')

@section('content')
<section class="menu-section">
    <h1>Our Burger Menu</h1>

    <form action="/menu" method="GET" style="text-align:center; margin-bottom:35px;">
        <input 
            type="text" 
            name="search" 
            value="{{ $search ?? '' }}"
            placeholder="Cari menu burger..."
            style="
                width: 350px;
                padding: 14px 18px;
                border: 1px solid #ddd;
                border-radius: 10px;
                outline: none;
                font-size: 16px;
            "
        >

        <button 
            type="submit"
            style="
                background:#ff6b00;
                color:white;
                border:none;
                padding:14px 22px;
                border-radius:10px;
                font-weight:bold;
                cursor:pointer;
                margin-left:8px;
            "
        >
            Cari
        </button>

        @if(!empty($search))
            <a href="/menu" style="
                margin-left:10px;
                color:#ff6b00;
                font-weight:bold;
                text-decoration:none;
            ">
                Reset
            </a>
        @endif
    </form>

    <div class="menu-grid">
        @foreach($burgers as $burger)
        <div class="menu-card">

            <img src="{{ asset('images/' . $burger->image) }}" alt="{{ $burger->name }}">

            <h3>{{ $burger->name }}</h3>

            <p>{{ $burger->description }}</p>

            <h4>Rp {{ number_format($burger->price, 0, ',', '.') }}</h4>

            <p>Stok: {{ $burger->stock }}</p>

            @if($burger->stock > 0)
                <form method="POST" action="{{ route('cart.add', $burger->id) }}">
                    @csrf
                    <button type="submit">
                        Tambah ke Keranjang
                    </button>
                </form>
            @else
                <button disabled>
                    Stok Habis
                </button>
            @endif

        </div>
        @endforeach
    </div>
</section>
@endsection