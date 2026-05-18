@extends('layout')

@section('content')

<style>
    .burger-admin-container {
        padding: 40px;
        min-height: 100vh;
        background: #fff8f0;
    }

    .burger-admin-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
    }

    .burger-admin-header h1 {
        font-size: 32px;
        color: #222;
    }

    .add-btn {
        background: #ff6b00;
        color: white;
        padding: 12px 20px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: bold;
        transition: 0.3s;
    }

    .add-btn:hover {
        background: #e55d00;
    }

    .burger-table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    }

    .burger-table th {
        background: #ff6b00;
        color: white;
        padding: 18px;
        text-align: left;
    }

    .burger-table td {
        padding: 18px;
        border-bottom: 1px solid #eee;
        vertical-align: middle;
    }

    .burger-table tr:hover {
        background: #fff3e8;
    }

    .burger-img {
        width: 90px;
        height: 90px;
        object-fit: cover;
        border-radius: 15px;
    }

    .price {
        color: #ff6b00;
        font-weight: bold;
    }

    .action-btn {
        padding: 8px 14px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 14px;
        font-weight: bold;
        margin-right: 5px;
    }

    .edit-btn {
        background: #3498db;
        color: white;
    }

    .delete-btn {
        background: #e74c3c;
        color: white;
    }

    .empty-data {
        text-align: center;
        padding: 40px;
        color: #777;
    }

    @media(max-width: 768px) {
        .burger-admin-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }

        .burger-table {
            display: block;
            overflow-x: auto;
        }
    }
</style>

<div class="burger-admin-container">

    <div class="burger-admin-header">
    <h1>Kelola Menu Burger Bun 🍔</h1>

    <a href="/admin/dashboard" class="add-btn">
        Dashboard
    </a>
</div>

<div style="margin-bottom: 30px; text-align: right;">
    <a href="/admin/burger/create" class="add-btn">
        + Tambah Menu
    </a>
</div>

    <table class="burger-table">

        <thead>
            <tr>
                <th>Gambar</th>
                <th>Nama Menu</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($burgers as $burger)

            <tr>
                <td>
                    <img src="{{ asset('images/' . $burger->image) }}" class="burger-img">
                </td>

                <td>
                    <strong>{{ $burger->name }}</strong>
                </td>

                <td class="price">
                    Rp {{ number_format($burger->price) }}
                </td>

                <td>
                    {{ $burger->stock }}
                </td>

                <td>
                    <a href="/admin/burger/edit/{{ $burger->id }}" class="action-btn edit-btn">
                        Edit
                    </a>

                    <a href="/admin/burger/delete/{{ $burger->id }}"
                       class="action-btn delete-btn"
                       onclick="return confirm('Yakin ingin menghapus burger ini?')">
                        Hapus
                    </a>
                </td>
            </tr>

            @empty
            <tr>
                <td colspan="5" class="empty-data">
                    Belum ada menu 
                </td>
            </tr>
            @endforelse
        </tbody>

    </table>

</div>

@endsection