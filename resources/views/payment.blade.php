@extends('layout')

@section('content')
<section class="payment-section">
    <h1>Payment</h1>

    @php $total = 0; @endphp

    @foreach($cart as $item)
        @php $total += $item['price'] * $item['quantity']; @endphp
    @endforeach

    <div class="payment-box">
        <h2>Total Pembayaran</h2>
        <h3>Rp {{ number_format($total, 0, ',', '.') }}</h3>

        <form method="POST" action="/pay" enctype="multipart/form-data">
            @csrf

            <input type="text" name="customer_name" placeholder="Nama pembeli" required>

            <select name="payment_method" id="payment_method" required onchange="showPaymentInfo()">
                <option value="">Pilih metode pembayaran</option>
                <option value="Cash">Cash</option>
                <option value="Transfer Bank">Transfer Bank</option>
                <option value="QRIS">QRIS</option>
                <option value="E-Wallet">E-Wallet</option>
            </select>

            <div id="payment-info" style="margin-top: 15px;"></div>

            <div id="proof-upload" style="margin-top:15px; display:none;">
                <input type="file" name="payment_proof" accept="image/*">
            </div>
                <textarea
                    name="request_note"
                    placeholder="Contoh: tanpa saus, tambah keju, pedas, request menu tertentu..."
                    rows="4"
                    style="width:100%; padding:15px; margin-top:15px; margin-bottom:20px; border:none; border-radius:10px; background:#f5f5f5;">
                </textarea>
            <button type="submit">Pay</button>
        </form>
    </div>
</section>

<script>
function showPaymentInfo() {
    const method = document.getElementById('payment_method').value;
    const info = document.getElementById('payment-info');
    const proof = document.getElementById('proof-upload');

    if (method === 'Transfer Bank') {
        proof.style.display = 'block';

        info.innerHTML = `
            <div style="background:#fff3e8; padding:15px; border-radius:10px;">
                <strong>Transfer Bank</strong><br>
                Bank: BCA<br>
                No Rekening: 1234567890<br>
                Atas Nama: Burger Bun
            </div>
        `;
    } 
    else if (method === 'QRIS') {
        proof.style.display = 'block';

        info.innerHTML = `
            <div style="background:#fff3e8; padding:15px; border-radius:10px; text-align:center;">
                <strong>Scan QRIS</strong><br><br>
                <img src="{{ asset('images/qris.png.jpeg') }}" style="width:200px;">
            </div>
        `;
    } 
    else if (method === 'E-Wallet') {
        proof.style.display = 'block';

        info.innerHTML = `
            <div style="background:#fff3e8; padding:15px; border-radius:10px;">
                <strong>E-Wallet</strong><br>
                DANA / OVO / GoPay<br>
                081289725770
            </div>
        `;
    } 
    else if (method === 'Cash') {
        proof.style.display = 'none';

        info.innerHTML = `
            <div style="background:#fff3e8; padding:15px; border-radius:10px;">
                Bayar langsung saat ambil pesanan
            </div>
        `;
    } 
    else {
        proof.style.display = 'none';
        info.innerHTML = '';
    }
}
</script>
@endsection