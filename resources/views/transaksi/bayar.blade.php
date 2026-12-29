<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran — {{ $transaksi->kode_transaksi }}</title>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; background: #f9fafb; color: #111827; margin: 0; padding: 24px; }
        .container { max-width: 560px; margin: 0 auto; background: #fff; border: 1px solid #e5e7eb; border-radius: 10px; padding: 20px; }
        .header { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 18px; }
        .btn-back { padding: 8px 12px; background: #e5e7eb; color: #1f2937; text-decoration: none; border-radius: 6px; font-size: 13px; }
        .tabs { display: flex; gap: 10px; margin-bottom: 18px; }
        .tab-btn { padding: 10px 18px; border-radius: 6px; border: 1px solid #d1d5db; background: #fff; color: #111827; font-weight: 700; cursor: pointer; }
        .tab-btn.active-cash { background: #16a34a; color: #fff; border-color: #16a34a; }
        .tab-btn.active-qris { background: #2563eb; color: #fff; border-color: #2563eb; }
        .panel { border: 1px solid #e5e7eb; border-radius: 8px; padding: 18px; }
        .cash-row { display: flex; gap: 8px; align-items: center; }
        .cash-btn { padding: 10px 14px; border-radius: 6px; font-weight: 700; cursor: pointer; border: 1px solid #d1d5db; background: #f3f4f6; }
        .cash-btn.plus { background: #dcfce7; color: #166534; border-color: #86efac; }
        .cash-input { flex: 1; padding: 10px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 16px; font-weight: 700; }
        .kembalian-box { margin-top: 14px; padding: 12px; background: #f9fafb; border-radius: 6px; display: flex; justify-content: space-between; font-size: 16px; }
        .btn-submit { margin-top: 16px; width: 100%; padding: 11px; background: #16a34a; color: #fff; border: none; border-radius: 6px; font-weight: 700; cursor: pointer; }
        .alert-ok { padding: 12px; background: #ecfdf5; border: 1px solid #6ee7b7; color: #065f46; border-radius: 6px; margin-bottom: 16px; }
        .alert-err { padding: 12px; background: #fef2f2; border: 1px solid #fca5a5; color: #991b1b; border-radius: 6px; margin-bottom: 16px; }
    </style>
</head>
<body>
    @php($total = (float) $transaksi->total_bayar)

    <div class="container">
        <div class="header">
            <div>
                <h2 style="margin: 0;">Pembayaran — {{ $transaksi->kode_transaksi }}</h2>
                <p style="margin: 4px 0 0; color: #6b7280; font-size: 14px;">
                    Total: <strong>Rp {{ number_format($total, 0, ',', '.') }}</strong> •
                    Status: <strong>{{ strtoupper($transaksi->status_pembayaran ?? 'belum_bayar') }}</strong>
                </p>
            </div>
            <a href="{{ route('transaksi.index') }}" class="btn-back">Kembali</a>
        </div>

        @if(session('success'))
            <div class="alert-ok">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert-err">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="tabs">
            <button type="button" id="tab-cash" class="tab-btn active-cash" onclick="pilihMetode('cash')">Cash</button>
            <button type="button" id="tab-qris" class="tab-btn" onclick="pilihMetode('qris')">QRIS (Midtrans)</button>
        </div>

        {{-- CASH --}}
        <div id="panel-cash" class="panel">
            <form action="{{ route('transaksi.bayar.cash', $transaksi) }}" method="POST">
                @csrf
                <label for="uang-diterima" style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px;">
                    Uang Diterima (Rp)
                </label>
                <div class="cash-row">
                    <button type="button" class="cash-btn" onclick="ubahUang(-5000)">-5rb</button>
                    <input type="number" id="uang-diterima" name="uang_diterima"
                           class="cash-input" min="{{ $total }}" step="500"
                           value="{{ old('uang_diterima', $total) }}" oninput="hitungKembalian()" required>
                    <button type="button" class="cash-btn plus" onclick="ubahUang(5000)">+5rb</button>
                    <button type="button" class="cash-btn plus" onclick="ubahUang(10000)">+10rb</button>
                </div>

                <div class="kembalian-box">
                    <span>Kembalian:</span>
                    <strong id="kembalian-text">Rp 0</strong>
                </div>

                <button type="submit" id="btn-submit-cash" class="btn-submit">
                    Selesaikan Pembayaran Cash
                </button>
            </form>
        </div>

        {{-- QRIS --}}
        <div id="panel-qris" class="panel" style="display: none;">
            <p style="margin-top: 0; font-size: 14px; color: #4b5563;">
                Nominal otomatis mengikuti total pesanan (<strong>Rp {{ number_format($total, 0, ',', '.') }}</strong>).
            </p>

            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <form action="{{ route('transaksi.bayar.qris', $transaksi) }}" method="POST">
                    @csrf
                    <button type="submit" style="padding: 10px 16px; background: #2563eb; color: #fff; border: none; border-radius: 6px; font-weight: 600; cursor: pointer;">
                        {{ $transaksi->snap_token ? 'Buat Ulang QRIS' : 'Generate QRIS Midtrans' }}
                    </button>
                </form>

                @if($transaksi->snap_token)
                    <button type="button" id="btn-tampil-qris" style="padding: 10px 18px; background: #111827; color: #fff; border: none; border-radius: 6px; font-weight: 700; cursor: pointer;">
                        Tampilkan QRIS
                    </button>
                @endif
            </div>

            @if($transaksi->midtrans_order_id)
                <p style="margin: 12px 0 0; font-size: 12px; color: #6b7280;">
                    Order ID: <code>{{ $transaksi->midtrans_order_id }}</code>
                </p>
            @endif
        </div>
    </div>

    @if($transaksi->snap_token && $clientKey)
        <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ $clientKey }}"></script>
    @endif
    <script>
        (function () {
            const totalPesanan = {{ $total }};
            const inputUang = document.getElementById('uang-diterima');
            const kembalianEl = document.getElementById('kembalian-text');
            const btnCash = document.getElementById('btn-submit-cash');

            function formatRupiah(nilai) {
                return 'Rp ' + Math.round(nilai).toLocaleString('id-ID');
            }

            window.hitungKembalian = function () {
                const diterima = parseFloat(inputUang.value || 0);
                const selisih = diterima - totalPesanan;
                kembalianEl.textContent = formatRupiah(Math.max(0, selisih));
                const cukup = diterima >= totalPesanan;
                btnCash.disabled = !cukup;
                btnCash.style.opacity = cukup ? '1' : '0.5';
            };

            window.ubahUang = function (delta) {
                const saatIni = parseFloat(inputUang.value || totalPesanan);
                inputUang.value = Math.max(totalPesanan, saatIni + delta);
                hitungKembalian();
            };

            window.pilihMetode = function (metode) {
                const isCash = metode === 'cash';
                document.getElementById('panel-cash').style.display = isCash ? 'block' : 'none';
                document.getElementById('panel-qris').style.display = isCash ? 'none' : 'block';
                document.getElementById('tab-cash').className = 'tab-btn' + (isCash ? ' active-cash' : '');
                document.getElementById('tab-qris').className = 'tab-btn' + (!isCash ? ' active-qris' : '');
            };

            function bukaSnapQris() {
                @if($transaksi->snap_token)
                if (typeof window.snap === 'undefined') {
                    alert('Snap.js belum termuat. Cek MIDTRANS_CLIENT_KEY dan koneksi internet.');
                    return;
                }
                window.snap.pay('{{ $transaksi->snap_token }}', {
                    onSuccess: function () {
                        fetch('{{ route('transaksi.bayar.qris.konfirmasi', $transaksi) }}', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            }
                        })
                        .then(res => res.json())
                        .then(data => {
                            window.location.href = data.redirect || '{{ route('transaksi.show', $transaksi) }}';
                        });
                    },
                    onPending: function () {
                        alert('Menunggu pembayaran QRIS selesai di simulator Midtrans.');
                    },
                    onError: function () {
                        alert('Pembayaran QRIS gagal.');
                    }
                });
                @endif
            }

            const btnQris = document.getElementById('btn-tampil-qris');
            if (btnQris) {
                btnQris.addEventListener('click', bukaSnapQris);
            }

            @if($transaksi->metode_pembayaran === 'qris' && $transaksi->snap_token && session('success'))
                pilihMetode('qris');
                setTimeout(bukaSnapQris, 250);
            @endif

            hitungKembalian();
        })();
    </script>
</body>
</html>