@extends('layout')

@section('content')

<style>
    .proof-container {
        min-height: 100vh;
        background: #fff8f0;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 40px;
    }

    .proof-card {
        background: white;
        padding: 30px;
        border-radius: 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        text-align: center;
        max-width: 700px;
        width: 100%;
    }

    .proof-card h1 {
        margin-bottom: 20px;
        color: #222;
    }

    .proof-card img {
        max-width: 100%;
        max-height: 500px;
        border-radius: 15px;
        margin-bottom: 25px;
    }

    .back-btn {
        background: #ff6b00;
        color: white;
        padding: 12px 20px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: bold;
        display: inline-block;
    }
</style>

<div class="proof-container">
    <div class="proof-card">
        <h1>Bukti Pembayaran</h1>

        <img src="{{ asset('payment_proofs/' . $file) }}" alt="Bukti Pembayaran">

        <br>

        <a href="/admin/dashboard" class="back-btn">
            Kembali ke Dashboard
        </a>
    </div>
</div>

@endsection