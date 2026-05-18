@extends('layout')

@section('content')

<style>
    .form-container {
        min-height: 100vh;
        background: #fff8f0;
        padding: 50px 20px;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .form-card {
        background: white;
        width: 100%;
        max-width: 650px;
        padding: 40px;
        border-radius: 25px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    }

    .form-card h1 {
        margin-bottom: 30px;
        color: #222;
        text-align: center;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: bold;
        color: #444;
    }

    .form-control {
        width: 100%;
        padding: 14px;
        border: 1px solid #ddd;
        border-radius: 12px;
        outline: none;
        font-size: 15px;
    }

    textarea.form-control {
        min-height: 120px;
        resize: vertical;
    }

    .burger-preview {
        width: 150px;
        height: 150px;
        object-fit: cover;
        border-radius: 20px;
        margin-top: 10px;
        border: 3px solid #ff6b00;
    }

    .submit-btn {
        width: 100%;
        background: #ff6b00;
        color: white;
        border: none;
        padding: 15px;
        border-radius: 12px;
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s;
    }

    .submit-btn:hover {
        background: #e55d00;
    }

    .back-btn {
        display: inline-block;
        margin-top: 20px;
        text-decoration: none;
        color: #666;
        font-weight: bold;
    }

    .back-btn:hover {
        color: #ff6b00;
    }
</style>

<div class="form-container">

    <div class="form-card">

        <h1>Edit Menu Burger 🍔</h1>

        <form method="POST"
              action="/admin/burger/update/{{ $burger->id }}"
              enctype="multipart/form-data">

            @csrf

            <div class="form-group">
                <label>Nama Burger</label>

                <input type="text"
                       name="name"
                       class="form-control"
                       value="{{ $burger->name }}"
                       required>
            </div>

            <div class="form-group">
                <label>Deskripsi</label>

                <textarea name="description"
                          class="form-control">{{ $burger->description }}</textarea>
            </div>

            <div class="form-group">
                <label>Harga</label>

                <input type="number"
                       name="price"
                       class="form-control"
                       value="{{ $burger->price }}"
                       required>
            </div>

            <div class="form-group">
     

            <div class="form-group">

                <label>Gambar Saat Ini</label>

                <br>

                <img src="{{ asset('images/' . $burger->image) }}"
                     class="burger-preview">

            </div>

            <div class="form-group">
                <label>Stok</label>

                 <input
                    type="number"
                    name="stock"
                    value="{{ $burger->stock ?? 0 }}"
                    placeholder="Stok"
                    required
                >
            </div>

            <button type="submit" class="submit-btn">
                Update Burger
            </button>

        </form>

        <a href="/admin/burger" class="back-btn">
            ← Kembali ke Kelola Burger
        </a>

    </div>

</div>

@endsection