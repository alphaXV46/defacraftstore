@extends('layouts.app')

@section('content')
<div class="container mt-5 mb-5 text-center" style="max-width: 520px;">
    <div class="card shadow-sm p-5" style="border-radius: 20px; border: none; background: #f8faff;">
        <h2 class="fw-bold text-primary">Selesaikan Pembayaran <i class="fas fa-star"></i></h2>
        <p class="text-muted">Pesanan <strong>#{{ $transaksi->id }}</strong> berhasil dibuat.</p>

        <div class="my-4">
            <h4 class="mb-1">Total Bayar:</h4>
            <h2 class="text-dark fw-bold">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</h2>
        </div>

        <button id="pay-button" class="btn btn-primary btn-lg px-5 shadow" style="border-radius: 50px;">
            <i class="fas fa-qrcode"></i> Bayar Sekarang (QRIS)
        </button>

        <p class="mt-3 text-muted small">Jika popup tidak muncul, klik tombol di atas.</p>

        <hr class="my-4">

        {{-- Tombol Cek Status --}}
        <p class="text-muted small mb-2">Sudah selesai bayar di simulator? Klik tombol di bawah untuk memperbarui status pesanan.</p>
        <button id="cek-status-btn" class="btn btn-outline-info w-100" onclick="cekStatusPembayaran()" style="border-radius: 50px;">
            <i class="fas fa-sync-alt"></i> Cek Status Pembayaran
        </button>

        {{-- Alert feedback --}}
        <div id="cek-status-result" class="mt-3" style="display:none;"></div>

        <div class="mt-4">
            <a href="{{ route('transaksi.show', $transaksi->id) }}" class="text-muted small">
                <i class="fas fa-eye"></i> Lihat Detail Pesanan
            </a>
        </div>
    </div>
</div>

<script src="{{ config('services.midtrans.snap_url') }}" data-client-key="{{ config('services.midtrans.client_key') }}"></script>

<script type="text/javascript">
    const payButton = document.getElementById('pay-button');
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    const checkStatusUrl = "{{ route('transaksi.check.status', $transaksi->id) }}";

    function triggerSnap() {
        window.snap.pay('{{ $snapToken }}', {
            onSuccess: function(result) {
                // Bayar sukses — langsung sync status ke server
                cekStatusPembayaran(true);
            },
            onPending: function(result) {
                // Masih pending (misal VA belum transfer)
                window.location.href = "{{ route('transaksi.riwayat') }}";
            },
            onError: function(result) {
                alert("Pembayaran gagal! Silakan coba lagi.");
            },
            onClose: function() {
                // User tutup popup — tampilkan tombol cek status
                document.getElementById('cek-status-result').style.display = 'block';
                document.getElementById('cek-status-result').innerHTML =
                    '<div class="alert alert-warning small">Popup ditutup. Jika sudah bayar, klik tombol Cek Status di atas.</div>';
            }
        });
    }

    async function cekStatusPembayaran(autoRedirect = false) {
        const btn = document.getElementById('cek-status-btn');
        const resultDiv = document.getElementById('cek-status-result');

        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengecek...';
        resultDiv.style.display = 'none';

        try {
            const res = await fetch(checkStatusUrl, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                }
            });

            const data = await res.json();

            if (data.status === 'paid') {
                resultDiv.innerHTML = '<div class="alert alert-success small"><i class="fas fa-check-circle"></i> Pembayaran berhasil! Mengalihkan ke detail pesanan...</div>';
                resultDiv.style.display = 'block';
                setTimeout(() => {
                    window.location.href = "{{ route('transaksi.success', $transaksi->id) }}";
                }, 1500);
            } else {
                resultDiv.innerHTML = '<div class="alert alert-warning small"><i class="fas fa-clock"></i> Status: <strong>' + (data.status ?? 'pending') + '</strong>. Jika sudah bayar, tunggu sebentar lalu coba lagi.</div>';
                resultDiv.style.display = 'block';
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-sync-alt"></i> Cek Status Pembayaran';
            }
        } catch (e) {
            resultDiv.innerHTML = '<div class="alert alert-danger small">Gagal mengecek status. Silakan coba lagi.</div>';
            resultDiv.style.display = 'block';
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-sync-alt"></i> Cek Status Pembayaran';
        }
    }

    // Buka Snap otomatis saat halaman load
    window.onload = triggerSnap;
    payButton.onclick = triggerSnap;
</script>
@endsection