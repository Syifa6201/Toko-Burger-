@extends('layout')

@section('content')

<style>
    .report-container {
        padding: 40px;
        min-height: 100vh;
        background: #fff8f0;
    }

    .report-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
    }

    .report-card {
        background: white;
        padding: 25px;
        border-radius: 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        margin-bottom: 20px;
    }

    .report-btn {
        background: #ff6b00;
        color: white;
        padding: 12px 20px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: bold;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th, td {
        padding: 15px;
        border-bottom: 1px solid #eee;
        text-align: left;
    }
</style>

<div class="report-container">

    <div class="report-header">
        <h1>Laporan Penjualan</h1>

        <div>
            <a href="/admin/dashboard" class="report-btn">Dashboard</a>
            <a href="/admin/report/export" class="report-btn">Export CSV</a>
        </div>
    </div>

    <div class="report-card">
        <h2>Total Pendapatan</h2>
        <h1>Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h1>
    </div>

    <div class="report-card">
        <h2>Data Pesanan</h2>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                </tr>
            </thead>

            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td>#{{ $order->id }}</td>
                        <td>{{ $order->customer_name ?? '-' }}</td>
                        <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                        <td>{{ $order->status }}</td>
                        <td>{{ $order->created_at }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">Belum ada data pesanan</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection