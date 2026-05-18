@extends('layout')

@section('content')

<section class="hero">
    <div class="hero-content">
        <h2>Nikmati Burger Terbaik</h2>
        <h1>Burger Spesial</h1>
        <p>
            Burger lezat dengan bahan berkualitas, daging pilihan,
            sayuran segar, dan cita rasa yang menggugah selera.
        </p>

        <div class="hero-buttons">
            <a href="/menu" class="btn-primary">Lihat Menu</a>
            <a href="/cart" class="btn-outline">Keranjang</a>
        </div>
    </div>
</section>

<section class="story">
    <div class="story-image">
        <img src="{{ asset('images/burger-about.jpg') }}">
    </div>

    <div class="story-text">
        <h5>Cerita Kami</h5>
        <h2>
            Burger lezat dengan kualitas terbaik dan
            <span>bahan pilihan</span>
        </h2>
        <p>
            Burger Bun menyediakan berbagai pilihan burger lezat
            yang dibuat dari bahan segar, daging berkualitas,
            dan resep pilihan untuk memberikan rasa terbaik.
        </p>

        <a href="/about" class="btn-primary">Selengkapnya</a>
    </div>
</section>

@endsection