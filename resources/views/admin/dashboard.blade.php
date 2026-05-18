@extends('layout')

@section('content')

<style>
    .admin-dashboard {
        padding: 40px;
        background: #fff8f0;
        min-height: 100vh;
    }

    .admin-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 30px;
    }

    .admin-header h1 {
        font-size: 40px;
        color: #222;
        margin: 0;
    }

    .admin-header p {
        color: #666;
        margin-top: 10px;
        font-size: 20px;
    }

    .header-right {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 12px;
    }

    .admin-actions {
        display: flex;
        gap: 10px;
    }

    .admin-btn {
        background: #ff6b00;
        color: white;
        padding: 12px 20px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: bold;
        transition: 0.3s;
    }

    .admin-btn:hover {
        background: #e55d00;
    }

    .website-btn {
        background: white;
        color: #ff6b00;
        padding: 12px 20px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: bold;
        border: 2px solid #ff6b00;
        transition: 0.3s;
    }

    .website-btn:hover {
        background: #ff6b00;
        color: white;
    }

    .dashboard-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 20px;
    }

    .dashboard-card {
        background: white;
        padding: 25px;
        border-radius: 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        margin-bottom: 20px;
    }

    .dashboard-card h2 {
        margin-bottom: 20px;
        color: #222;
    }

    .chart-box {
        height: 300px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    table th,
    table td {
        padding: 15px;
        text-align: left;
        border-bottom: 1px solid #eee;
    }

    table th {
        color: #555;
    }

    .status {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: bold;
    }

    .success {
        background: #d4edda;
        color: #28a745;
    }

    .pending {
        background: #fff0c2;
        color: #a87900;
    }

    .menu-list {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .menu-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #fff8f0;
        padding: 15px;
        border-radius: 15px;
    }

    .menu-item h4 {
        margin: 0;
    }

    .menu-item span {
        color: #ff6b00;
        font-weight: bold;
    }

    .complete-btn {
        background: #28a745;
        color: white;
        border: none;
        padding: 8px 14px;
        border-radius: 8px;
        font-weight: bold;
        cursor: pointer;
    }

    .proof-link {
        color: #ff6b00;
        font-weight: bold;
        text-decoration: none;
    }

    .report-btn {
        background: #ff6b00;
        color: white;
        padding: 12px 18px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: bold;
    }

        .report-section {
        width: 100%;
        padding: 20px 40px;
        box-sizing: border-box;
    }

    .report-card {
        background: white;
        padding: 30px;
        border-radius: 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        width: 100%;
    }

    .report-card h2 {
        margin: 0 0 10px 0;
        font-size: 32px;
        color: #222;
    }

    .report-card p {
        margin: 0 0 20px 0;
        font-size: 18px;
        color: #666;
    }

    .cancel-order-btn {
        background: #e74c3c;
        color: white;
        border: none;
        padding: 8px 14px;
        border-radius: 8px;
        font-weight: bold;
        cursor: pointer;
    }

    .cancelled {
        background: #f8d7da;
        color: #dc3545;
    }

</style>

<div class="admin-dashboard">

    <div class="admin-header">
        <div>
            <h1>Dashboard Admin 🍔</h1>
            <p>Selamat Datang, {{ session('user_name') }}</p>
        </div>

        <div class="header-right">
            <a href="/menu" class="website-btn">🌐 Lihat Website</a>

            <div class="admin-actions">
                            <a href="/admin/dashboard" class="admin-btn">Dashboard</a>
                            <a href="/admin/burger" class="admin-btn">Kelola Burger</a>
                            <div style="display:flex; gap:10px; margin-bottom:20px;">
            </div>
                <a href="/logout" class="admin-btn">Logout</a>
            </div>
        </div>
    </div>

    <div class="dashboard-card">
        <h2>Pesanan Terbaru</h2>

        <table>
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Request</th>
                    <th>Bukti</th>
                </tr>
            </thead>

            <tbody id="latestOrdersTable">
                <tr>
                    <td colspan="5">Loading...</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="dashboard-grid">

        <div class="dashboard-card">
            <h2>Pesanan</h2>

            <table>
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Menu</th>
                        <th>Bukti</th>
                        <th>Aksi</th>
                        <th>Review</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td>{{ $order->customer_name ?? 'Pelanggan' }}</td>

                            <td>
                                @foreach($order->items as $item)
                                    {{ $item->burger->name ?? $item->burger_name ?? '-' }}<br>
                                @endforeach
                            </td>
                            <td>
                                @if($order->payment_proof)
                                    <a class="proof-link" href="/admin/payment-proof/{{ $order->payment_proof }}">
                                        Lihat Bukti
                                    </a>
                                @else
                                    -
                                @endif
                            </td>

                            <td>
                                @if($order->status == 'Dibatalkan')
                                    <span class="status cancelled">
                                        Dibatalkan
                                    </span>

                                @elseif($order->status == 'Selesai')
                                    -

                                @else
                                    <form action="/admin/order/complete/{{ $order->id }}" method="POST">
                                        @csrf
                                        <button type="submit" class="complete-btn">
                                            Selesaikan
                                        </button>
                                    </form>

                                    <form action="/admin/order/cancel/{{ $order->id }}" method="POST" style="margin-top:8px;">
                                        @csrf
                                        <button type="submit" class="cancel-order-btn"
                                                onclick="return confirm('Yakin ingin membatalkan pesanan ini?')">
                                            Batalkan
                                        </button>
                                    </form>
                                @endif
                            </td>
                            <td>
                                @if($order->review)
                                    {{ $order->review->rating }}/5<br>
                                    {{ $order->review->comment ?? '-' }}
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">Belum ada pesanan</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="dashboard-card">
            <h2>Menu Populer</h2>

            <div class="menu-list">
                @forelse($popularMenus as $menu)
                    <div class="menu-item">
                        <div>
                            <h4>{{ $menu->name }}</h4>
                            <small>{{ $menu->order_items_count }} Terjual</small>
                        </div>

                        <span>Rp {{ number_format($menu->price / 1000, 0) }}K</span>
                    </div>
                @empty
                    <p>Belum ada data menu.</p>
                @endforelse
            </div>
        </div>

    </div>

    <div class="dashboard-card">
        <h2>Grafik Penjualan</h2>
        <div class="chart-box">
            <canvas id="salesChart"></canvas>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
async function loadDashboard() {
    try {
        const res = await fetch('/admin/dashboard/stats');
        const data = await res.json();

        let table = document.getElementById('latestOrdersTable');

        if (table) {
            table.innerHTML = '';

            if (data.latestOrders.length === 0) {
                table.innerHTML = `
                    <tr>
                        <td colspan="5">Belum ada pesanan</td>
                    </tr>
                `;
            } else {
                data.latestOrders.forEach(order => {
                    table.innerHTML += `
                        <tr>
                            <td>${order.customer_name ?? 'Pelanggan'}</td>
                            <td>Rp ${Number(order.total_price).toLocaleString()}</td>
                            <td>
                                ${
                                    order.status === 'Selesai'
                                    ? `<span class="status success">Selesai</span>`
                                    : order.status === 'Dibatalkan'
                                    ? `<span class="status cancelled">Dibatalkan</span>`
                                    : `<span class="status pending">Diproses</span>`
                                }
                            </td>

                            <td>
                                ${order.request_note ? order.request_note : '-'}
                            </td>

                            <td>
                                ${
                                    order.payment_proof
                                    ? `<a class="proof-link" href="/admin/payment-proof/${order.payment_proof}">Lihat Bukti</a>`
                                    : '-'
                                }
                            </td>
                        </tr>
                    `;
                });
            }
        }

        const ctx = document.getElementById('salesChart');

        if (ctx) {
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: data.salesLabels,
                    datasets: [{
                        label: 'Pendapatan per Penjualan',
                        data: data.salesData,
                        borderWidth: 3,
                        tension: 0.4,
                        fill: false
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        }

    } catch (err) {
        console.log(err);
    }
}

loadDashboard();
</script>

<div class="report-section">
    <div class="report-card">
        <h2>Laporan Penjualan</h2>
        <p>Lihat seluruh data pesanan dan export laporan penjualan.</p>

        <a href="/admin/report" class="report-btn">
            Buka Laporan
        </a>
    </div>
</div>

@endsection