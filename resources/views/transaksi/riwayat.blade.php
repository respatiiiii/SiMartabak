@extends('bahan-baku._layout')

@section('title', 'Riwayat Transaksi')

@section('content')
    <div class="page-header no-print">
        <div>
            <h1 class="page-title">Riwayat Transaksi</h1>
            <p class="page-subtitle">
                Pantau transaksi masuk, status pesanan, dan pembatalan
            </p>
        </div>

        <a href="{{ route('transaksi.create') }}" class="btn btn-primary">
            + Buat Transaksi
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success no-print">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger no-print">
            @foreach ($errors->all() as $err)
                <div>{{ $err }}</div>
            @endforeach
        </div>
    @endif

    {{-- Filter Transaksi --}}
    <div class="card no-print" style="margin-bottom: 20px;">
        <form method="GET"
              action="{{ route('transaksi.index') }}"
              class="filters">

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari kode transaksi..."
                class="input"
            >

            <select name="status" class="select">
                <option value="">Semua Status</option>
                <option value="diproses" {{ request('status') === 'diproses' ? 'selected' : '' }}>
                    Diproses
                </option>
                <option value="selesai" {{ request('status') === 'selesai' ? 'selected' : '' }}>
                    Selesai
                </option>
                <option value="batal" {{ request('status') === 'batal' ? 'selected' : '' }}>
                    Batal
                </option>
            </select>

            <button type="submit" class="btn btn-outline">
                Filter
            </button>
        </form>
    </div>

    {{-- Tabel Transaksi --}}
    <div class="card table-wrap no-print">
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Tanggal</th>
                    <th>Kasir</th>
                    <th>Total Bayar</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($transaksis as $trx)
                    <tr>
                        <td>
                            <strong>{{ $trx->kode_transaksi }}</strong>
                        </td>

                        <td>{{ $trx->tanggal }}</td>

                        <td>{{ $trx->user->name ?? '-' }}</td>

                        <td>
                            <strong>
                                Rp {{ number_format($trx->total_bayar, 0, ',', '.') }}
                            </strong>
                        </td>

                        <td>
                            @if ($trx->status === 'selesai')
                                <span class="pill pill-ok">Selesai</span>
                            @elseif ($trx->status === 'batal')
                                <span class="pill pill-danger">Batal</span>
                            @else
                                <span class="pill">Diproses</span>
                            @endif

                            @if ($trx->metode_pembayaran)
                                <div class="page-subtitle" style="margin-top: 4px;">
                                    {{ strtoupper($trx->metode_pembayaran) }} • {{ $trx->status_pembayaran ?? 'belum_bayar' }}
                                </div>
                            @endif

                            @if ($trx->status === 'batal' && $trx->alasan_batal)
                                <div class="page-subtitle">
                                    Alasan: {{ $trx->alasan_batal }}
                                </div>
                            @endif
                        </td>

                        <td>
                            <div style="display: flex; gap: 6px; flex-wrap: wrap; align-items: center;">

                                <button type="button"
                                        class="link-action js-open-struk"
                                        data-id="{{ $trx->id }}">
                                    Detail
                                </button>

                                @if ($trx->status === 'diproses')
                                    <a href="{{ route('transaksi.edit', $trx) }}"
                                       class="link-action">
                                        Edit Item
                                    </a>

                                    <button type="button"
                                            class="link-action js-open-bayar"
                                            data-id="{{ $trx->id }}">
                                        Selesai
                                    </button>
                                @elseif ($trx->status === 'selesai' && ($trx->status_pembayaran ?? 'belum_bayar') !== 'lunas')
                                    <button type="button"
                                            class="link-action js-open-bayar"
                                            data-id="{{ $trx->id }}">
                                        Bayar
                                    </button>
                                @endif

                                @if ($trx->status !== 'batal' && ($trx->status_pembayaran ?? 'belum_bayar') !== 'lunas')
                                    <form action="{{ route('transaksi.cancel', $trx) }}"
                                          method="POST"
                                          style="display: inline-flex; gap: 4px; align-items: center; flex-wrap: wrap;">
                                        @csrf
                                        @method('PATCH')

                                        <input
                                            type="text"
                                            name="alasan_batal"
                                            placeholder="Alasan batal..."
                                            required
                                            class="input"
                                            style="padding: 5px 8px; font-size: 12px; width: 130px;"
                                        >

                                        <button type="submit" class="link-action danger">
                                            Batalkan
                                        </button>
                                    </form>
                                @endif

                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 24px;">
                            Belum ada data transaksi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="no-print" style="margin-top: 16px;">
        {{ $transaksis->links('bahan-baku._pagination') }}
    </div>

    {{-- Overlay Struk / Detail Transaksi --}}
    @php
        $bayarId = request('bayar');
        $trxBayar = $bayarId ? $transaksis->firstWhere('id', (int) $bayarId) : null;
        $transaksiMap = [];
        foreach ($transaksis as $t) {
            $details = [];
            foreach ($t->details ?? [] as $item) {
                $qty = (int) ($item->qty ?? $item->jumlah ?? 1);
                $harga = (float) ($item->harga_satuan ?? $item->harga ?? ($item->menu->harga ?? 0));
                $subtotal = (float) ($item->subtotal ?? ($harga * $qty));

                $details[] = [
                    'nama' => $item->menu->nama_menu ?? $item->menu->nama ?? 'Menu',
                    'qty' => $qty,
                    'harga' => $harga,
                    'subtotal' => $subtotal,
                ];
            }

            $transaksiMap[$t->id] = [
                'kode' => $t->kode_transaksi,
                'tanggal' => (string) $t->tanggal,
                'kasir' => $t->user->name ?? '-',
                'status' => $t->status,
                'total' => (float) $t->total_bayar,
                'uangDiterima' => (float) ($t->uang_diterima ?? $t->total_bayar),
                'kembalian' => (float) ($t->kembalian ?? 0),
                'metode' => $t->metode_pembayaran,
                'statusBayar' => $t->status_pembayaran ?? 'belum_bayar',
                'orderId' => $t->midtrans_order_id,
                'paidAt' => $t->paid_at ? \Carbon\Carbon::parse($t->paid_at)->format('d/m/Y H:i') : null,
                'snapToken' => $t->snap_token,
                'cashUrl' => route('transaksi.bayar.cash', $t),
                'qrisUrl' => route('transaksi.bayar.qris', $t),
                'konfirmasiUrl' => route('transaksi.bayar.qris.konfirmasi', $t),
                'showUrl' => route('transaksi.show', $t),
                'details' => $details,
            ];
        }
        $midtransClientKey = config('services.midtrans.client_key');
    @endphp

    <div id="struk-overlay"
         class="no-print-backdrop"
         onclick="if (event.target === this) tutupOverlayStruk()"
         style="display: none; position: fixed; inset: 0; z-index: 1000; background: rgba(38, 22, 10, 0.56); backdrop-filter: blur(2px); align-items: center; justify-content: center; padding: 20px;">
        <div id="struk-area"
             style="width: 100%; max-width: 410px; max-height: 90vh; overflow-y: auto; background: #fffdf9; border: 1px solid #e2d4be; border-radius: 14px; box-shadow: 0 22px 54px rgba(0, 0, 0, 0.28); padding: 20px 18px; color: #2b1d12; font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;">
            <div style="text-align: center;">
                <div style="font-size: 17px; font-weight: 800; letter-spacing: 1px;">SIMARTABAK</div>
                <div style="font-size: 12px; color: #6b5b4b;">Martabak Pecenongan 78</div>
                <div style="font-size: 12px; color: #6b5b4b;">Struk Pembayaran Resmi</div>
            </div>

            <div style="border-top: 1px dashed #cbb89d; margin: 12px 0;"></div>

            <div id="st-meta" style="font-size: 12px; display: grid; gap: 4px;"></div>

            <div style="border-top: 1px dashed #cbb89d; margin: 12px 0;"></div>

            <div id="st-items" style="display: grid; gap: 8px; font-size: 12px;"></div>

            <div style="border-top: 1px dashed #cbb89d; margin: 12px 0;"></div>

            <div id="st-totals" style="display: grid; gap: 5px; font-size: 12px;"></div>

            <div style="border-top: 1px dashed #cbb89d; margin: 12px 0;"></div>

            <div id="st-footer" style="text-align: center; font-size: 12px; color: #5c4b3c; line-height: 1.5;"></div>

            <div class="no-print" style="display: flex; gap: 8px; margin-top: 14px;">
                <button type="button" id="st-btn-print" onclick="window.print()" class="btn btn-primary" style="flex: 1; display: none;">
                    Cetak Struk
                </button>
                <button type="button" onclick="tutupOverlayStruk()" class="btn btn-outline" style="padding: 9px 14px;">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    {{-- Overlay Pembayaran (Cash & Pembayaran Lainnya Midtrans) --}}
    <div id="pembayaran-overlay"
         class="no-print"
         onclick="if (event.target === this) tutupOverlayBayar()"
         style="display: {{ $trxBayar ? 'flex' : 'none' }}; position: fixed; inset: 0; z-index: 999; background: rgba(38, 22, 10, 0.52); backdrop-filter: blur(2px); align-items: center; justify-content: center; padding: 20px;">
        <div style="width: 100%; max-width: 540px; background: #faf6ef; border: 1px solid #eadfce; border-radius: 14px; box-shadow: 0 20px 50px rgba(0, 0, 0, 0.22); overflow: hidden; color: #2b1d12;">
            <div style="display: flex; justify-content: space-between; align-items: center; padding: 16px 20px; background: #fff; border-bottom: 1px solid #eadfce;">
                <div>
                    <h3 id="ov-title" style="margin: 0; font-size: 18px;">
                        Pembayaran {{ $trxBayar ? '— ' . $trxBayar->kode_transaksi : '' }}
                    </h3>
                    <div id="ov-subtitle" style="margin-top: 3px; font-size: 13px; color: #6b5b4b;">
                        @if ($trxBayar)
                            Total: <strong>Rp {{ number_format($trxBayar->total_bayar, 0, ',', '.') }}</strong> •
                            Status: <strong>{{ strtoupper($trxBayar->status_pembayaran ?? 'belum_bayar') }}</strong>
                        @endif
                    </div>
                </div>

                <button type="button" onclick="tutupOverlayBayar()" class="btn btn-outline" style="padding: 6px 12px;">
                    Tutup
                </button>
            </div>

            <div style="padding: 20px;">
                <div style="display: flex; gap: 10px; margin-bottom: 16px;">
                    <button type="button" id="ov-tab-cash" onclick="pilihTabOverlay('cash')"
                            style="padding: 9px 16px; border-radius: 8px; border: 1px solid #d97706; background: #d97706; color: #fff; font-weight: 700; cursor: pointer;">
                        Cash
                    </button>
                    <button type="button" id="ov-tab-qris" onclick="mulaiQrisLangsung()"
                            style="padding: 9px 16px; border-radius: 8px; border: 1px solid #b45309; background: #fff; color: #2b1d12; font-weight: 700; cursor: pointer;">
                        Pembayaran Lainnya
                    </button>
                </div>

                {{-- Panel Cash --}}
                <form id="ov-form-cash" method="POST"
                      action="{{ $trxBayar ? route('transaksi.bayar.cash', $trxBayar) : '#' }}"
                      style="background: #fff; border: 1px solid #eadfce; border-radius: 10px; padding: 16px;">
                    @csrf

                    <label for="ov-uang" style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px;">
                        Uang Diterima (Rp)
                    </label>

                    <div style="display: flex; gap: 8px; align-items: center;">
                        <button type="button" onclick="ubahUangOverlay(-5000)" class="btn btn-outline" style="padding: 9px 12px;">
                            -5rb
                        </button>
                        <input type="number" id="ov-uang" name="uang_diterima" step="500"
                               value="{{ $trxBayar ? (float) $trxBayar->total_bayar : 0 }}"
                               oninput="hitungKembalianOverlay()" required class="input"
                               style="flex: 1; font-size: 15px; font-weight: 700;">
                        <button type="button" onclick="ubahUangOverlay(5000)"
                                style="padding: 9px 12px; border-radius: 8px; border: 1px solid #f59e0b; background: #fef3c7; color: #92400e; font-weight: 700; cursor: pointer;">
                            +5rb
                        </button>
                        <button type="button" onclick="ubahUangOverlay(10000)"
                                style="padding: 9px 12px; border-radius: 8px; border: 1px solid #f59e0b; background: #fef3c7; color: #92400e; font-weight: 700; cursor: pointer;">
                            +10rb
                        </button>
                    </div>

                    <div style="margin-top: 12px; padding: 10px 12px; border-radius: 8px; background: #faf6ef; border: 1px solid #eadfce; display: flex; justify-content: space-between; font-size: 15px;">
                        <span>Kembalian</span>
                        <strong id="ov-kembalian">Rp 0</strong>
                    </div>

                    <button type="submit" id="ov-submit-cash" class="btn btn-primary" style="margin-top: 14px; width: 100%;">
                        Selesaikan Pembayaran Cash
                    </button>
                </form>

                {{-- Panel Status Midtrans (otomatis membuka Snap) --}}
                <div id="ov-panel-qris"
                     style="display: none; background: #fff; border: 1px solid #eadfce; border-radius: 10px; padding: 16px;">
                    <div id="ov-qris-status" style="font-size: 14px; color: #5c4b3c;">
                        Menyiapkan metode pembayaran Midtrans...
                    </div>
                    <div id="ov-order-info" style="margin-top: 8px; font-size: 12px; color: #6b5b4b;">
                        @if ($trxBayar && $trxBayar->midtrans_order_id)
                            Order ID: <code>{{ $trxBayar->midtrans_order_id }}</code>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        @media print {
            body * {
                visibility: hidden;
            }

            #struk-area,
            #struk-area * {
                visibility: visible;
            }

            .no-print-backdrop {
                position: static !important;
                background: transparent !important;
                padding: 0 !important;
                display: block !important;
            }

            #struk-area {
                position: fixed;
                left: 50%;
                top: 0;
                transform: translateX(-50%);
                width: 80mm;
                max-width: 100%;
                max-height: none !important;
                border: none !important;
                box-shadow: none !important;
                padding: 8px !important;
                background: #fff !important;
            }

            .no-print {
                display: none !important;
            }
        }
    </style>

    @if ($midtransClientKey)
        <script src="https://app.sandbox.midtrans.com/snap/snap.js"
                data-client-key="{{ $midtransClientKey }}"></script>
    @endif

    <script>
        (function () {
            const transaksiMap = <?php echo json_encode($transaksiMap, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?>;

            let totalAktif = {{ $trxBayar ? (float) $trxBayar->total_bayar : 0 }};
            let snapTokenAktif = <?php echo json_encode($trxBayar?->snap_token); ?>;
            let qrisUrlAktif = <?php echo json_encode($trxBayar ? route('transaksi.bayar.qris', $trxBayar) : ''); ?>;
            let konfirmasiUrlAktif = <?php echo json_encode($trxBayar ? route('transaksi.bayar.qris.konfirmasi', $trxBayar) : ''); ?>;
            let showUrlAktif = <?php echo json_encode($trxBayar ? route('transaksi.show', $trxBayar) : ''); ?>;
            const csrfToken = <?php echo json_encode(csrf_token()); ?>;

            function fmtRp(n) {
                return 'Rp ' + Math.round(Math.max(0, n)).toLocaleString('id-ID');
            }

            window.tutupOverlayStruk = function () {
                document.getElementById('struk-overlay').style.display = 'none';
            };

            window.bukaOverlayStruk = function (data) {
                const statusBayar = String(data.statusBayar || 'belum_bayar').toLowerCase();
                const isLunas = statusBayar === 'lunas' || (data.status === 'selesai' && data.metode === 'cash');

                const rowsMeta = [
                    ['Kode', '<strong>' + data.kode + '</strong>'],
                    ['Tanggal', data.tanggal || '-'],
                    ['Kasir', data.kasir || '-'],
                    ['Status', String(data.status || '-').toUpperCase()],
                    ['Status Bayar', '<strong>' + statusBayar.toUpperCase() + '</strong>'],
                ];
                if (data.metode) rowsMeta.push(['Metode', '<strong>' + String(data.metode).toUpperCase() + '</strong>']);
                if (data.orderId) rowsMeta.push(['Order ID', '<code>' + data.orderId + '</code>']);

                document.getElementById('st-meta').innerHTML = rowsMeta.map(function (r) {
                    return '<div style="display:flex;justify-content:space-between;gap:10px;"><span>' + r[0] + '</span><span>' + r[1] + '</span></div>';
                }).join('');

                const items = Array.isArray(data.details) ? data.details : [];
                document.getElementById('st-items').innerHTML = items.length
                    ? items.map(function (it) {
                        return '<div>' +
                            '<div style="font-weight:700;">' + it.nama + '</div>' +
                            '<div style="display:flex;justify-content:space-between;gap:10px;">' +
                            '<span>' + it.qty + ' x ' + fmtRp(it.harga) + '</span>' +
                            '<strong>' + fmtRp(it.subtotal) + '</strong>' +
                            '</div></div>';
                    }).join('')
                    : '<div style="text-align:center;color:#6b5b4b;">Total item: ' + fmtRp(data.total) + '</div>';

                let totalsHtml = '<div style="display:flex;justify-content:space-between;font-size:14px;">' +
                    '<span>TOTAL</span><strong>' + fmtRp(data.total) + '</strong></div>';

                if (data.metode === 'cash') {
                    totalsHtml += '<div style="display:flex;justify-content:space-between;"><span>Uang Diterima</span><span>' + fmtRp(data.uangDiterima) + '</span></div>' +
                        '<div style="display:flex;justify-content:space-between;"><span>Kembalian</span><span>' + fmtRp(data.kembalian) + '</span></div>';
                }
                document.getElementById('st-totals').innerHTML = totalsHtml;

                document.getElementById('st-footer').innerHTML = isLunas
                    ? '<div>LUNAS' + (data.paidAt ? ' • ' + data.paidAt : '') + '</div><div>Terima kasih telah berbelanja!</div>'
                    : '<div>Menunggu pelunasan pembayaran.</div>';

                document.getElementById('st-btn-print').style.display = isLunas ? 'inline-block' : 'none';
                document.getElementById('struk-overlay').style.display = 'flex';
            };

            window.hitungKembalianOverlay = function () {
                const inp = document.getElementById('ov-uang');
                const btn = document.getElementById('ov-submit-cash');
                if (!inp || !btn) return;
                const val = parseFloat(inp.value || 0);
                document.getElementById('ov-kembalian').textContent = fmtRp(val - totalAktif);
                const ok = val >= totalAktif;
                btn.disabled = !ok;
                btn.style.opacity = ok ? '1' : '0.5';
            };

            window.ubahUangOverlay = function (delta) {
                const inp = document.getElementById('ov-uang');
                if (!inp) return;
                inp.value = Math.max(totalAktif, parseFloat(inp.value || totalAktif) + delta);
                hitungKembalianOverlay();
            };

            window.pilihTabOverlay = function (tab) {
                const isCash = tab === 'cash';
                document.getElementById('ov-form-cash').style.display = isCash ? 'block' : 'none';
                document.getElementById('ov-panel-qris').style.display = isCash ? 'none' : 'block';
                document.getElementById('ov-tab-cash').style.background = isCash ? '#d97706' : '#fff';
                document.getElementById('ov-tab-cash').style.color = isCash ? '#fff' : '#2b1d12';
                document.getElementById('ov-tab-qris').style.background = !isCash ? '#b45309' : '#fff';
                document.getElementById('ov-tab-qris').style.color = !isCash ? '#fff' : '#2b1d12';
            };

            window.bukaOverlayBayar = function (data) {
                totalAktif = parseFloat(data.total || 0);
                snapTokenAktif = data.snapToken || null;
                qrisUrlAktif = data.qrisUrl || '';
                konfirmasiUrlAktif = data.konfirmasiUrl || '';
                showUrlAktif = data.showUrl || '';

                document.getElementById('ov-title').textContent = 'Pembayaran — ' + data.kode;
                document.getElementById('ov-subtitle').innerHTML =
                    'Total: <strong>' + fmtRp(totalAktif) + '</strong> • Status: <strong>' + (data.statusBayar || 'belum_bayar').toUpperCase() + '</strong>';
                document.getElementById('ov-form-cash').action = data.cashUrl;

                const inp = document.getElementById('ov-uang');
                inp.min = totalAktif;
                inp.value = totalAktif;

                document.getElementById('ov-qris-status').textContent = 'Menyiapkan metode pembayaran Midtrans...';
                document.getElementById('ov-order-info').innerHTML = data.orderId
                    ? 'Order ID: <code>' + data.orderId + '</code>'
                    : '';

                hitungKembalianOverlay();
                pilihTabOverlay('cash');
                document.getElementById('pembayaran-overlay').style.display = 'flex';
            };

            window.tutupOverlayBayar = function () {
                document.getElementById('pembayaran-overlay').style.display = 'none';
            };

            window.bukaSnapOverlay = function () {
                if (!snapTokenAktif || typeof window.snap === 'undefined') {
                    document.getElementById('ov-qris-status').textContent =
                        'Snap.js belum siap. Cek MIDTRANS_CLIENT_KEY di .env lalu restart server.';
                    return;
                }
                window.snap.pay(snapTokenAktif, {
                    onSuccess: function () {
                        fetch(konfirmasiUrlAktif, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': csrfToken,
                                'Accept': 'application/json'
                            }
                        })
                        .then(function (r) { return r.json(); })
                        .then(function (d) { window.location.href = d.redirect || showUrlAktif; });
                    },
                    onPending: function () {
                        document.getElementById('ov-qris-status').textContent = 'Menunggu pembayaran QRIS selesai.';
                    },
                    onError: function () {
                        document.getElementById('ov-qris-status').textContent = 'Pembayaran QRIS gagal.';
                    },
                    onClose: function () {
                        document.getElementById('ov-qris-status').textContent =
                            'Jendela pembayaran ditutup. Klik Pembayaran Lainnya lagi untuk membuka ulang.';
                    }
                });
            };

            window.mulaiQrisLangsung = function () {
                pilihTabOverlay('qris');
                const statusEl = document.getElementById('ov-qris-status');

                if (snapTokenAktif) {
                    statusEl.textContent = 'Membuka jendela pembayaran Midtrans...';
                    bukaSnapOverlay();
                    return;
                }

                if (!qrisUrlAktif) {
                    statusEl.textContent = 'URL QRIS tidak tersedia.';
                    return;
                }

                statusEl.textContent = 'Membuat sesi pembayaran Midtrans...';

                fetch(qrisUrlAktif, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    }
                })
                .then(async function (r) {
                    const data = await r.json().catch(function () { return {}; });
                    if (!r.ok) {
                        throw new Error(data.message || 'Gagal membuat transaksi Midtrans.');
                    }
                    return data;
                })
                .then(function (data) {
                    if (!data.snap_token) {
                        throw new Error('Snap token tidak diterima dari server.');
                    }
                    snapTokenAktif = data.snap_token;
                    if (data.order_id) {
                        document.getElementById('ov-order-info').innerHTML = 'Order ID: <code>' + data.order_id + '</code>';
                    }
                    statusEl.textContent = 'Jendela pembayaran Midtrans dibuka.';
                    bukaSnapOverlay();
                })
                .catch(function (err) {
                    statusEl.textContent = err.message || 'Terjadi kesalahan saat membuka Midtrans.';
                });
            };

            document.querySelectorAll('.js-open-struk').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const data = transaksiMap[btn.dataset.id];
                    if (data) {
                        window.bukaOverlayStruk(data);
                    }
                });
            });

            document.querySelectorAll('.js-open-bayar').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const data = transaksiMap[btn.dataset.id];
                    if (data) {
                        window.bukaOverlayBayar(data);
                    }
                });
            });

            @if ($trxBayar)
                @if ($trxBayar->metode_pembayaran === 'qris' && $trxBayar->snap_token && session('success'))
                    pilihTabOverlay('qris');
                    setTimeout(bukaSnapOverlay, 250);
                @else
                    pilihTabOverlay('cash');
                @endif
            @endif

            hitungKembalianOverlay();
        })();
    </script>
@endsection