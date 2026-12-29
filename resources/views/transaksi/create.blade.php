@extends('bahan-baku._layout')

@section('title', 'Kasir')

@section('content')
    @php
        $menuList = collect($menus ?? []);
        $menuJson = $menuList->map(function ($m) {
            $tersedia = (bool) (
                $m->is_available
                ?? $m->tersedia
                ?? data_get($m, 'availability.available')
                ?? true
            );

            return [
                'id' => $m->id,
                'nama' => $m->nama ?? $m->nama_menu ?? 'Menu Martabak',
                'harga' => (float) ($m->harga ?? $m->harga_satuan ?? 0),
                'tersedia' => $tersedia,
                'alasan' => $m->status_reason
                    ?? data_get($m, 'availability.reason')
                    ?? ($tersedia ? 'Sedang • Besar' : 'Tidak tersedia'),
            ];
        })->values();

        $antreanData = session('antrean_data');
        $antreanFlash = is_array($antreanData) ? null : (session('antrean') ?? session('kode_transaksi') ?? session('success'));
        $lastTrxId = is_array($antreanData) ? ($antreanData['id'] ?? null) : session('transaksi_id');
    @endphp

    <div class="page-header no-print">
        <div>
            <h1 class="page-title">Kasir Penjualan</h1>
            <p class="page-subtitle">Input pesanan pelanggan dan potong stok bahan baku otomatis</p>
        </div>
        <a href="{{ route('transaksi.index') }}" class="btn btn-outline">← Riwayat Transaksi</a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger no-print">
            @foreach ($errors->all() as $err)
                <div>{{ $err }}</div>
            @endforeach
        </div>
    @endif

    <div class="kasir-layout no-print">
        {{-- Kiri: Container Menu Martabak --}}
        <div class="card">
            <div style="display:flex; justify-content:space-between; align-items:center; gap:10px; margin-bottom:14px; flex-wrap:wrap;">
                <strong>Pilih Menu Martabak</strong>
                <span class="page-subtitle">Klik kartu menu untuk pilih ukuran loyang</span>
            </div>

            <div class="menu-grid">
                @forelse ($menuList as $m)
                    @php
                        $tersedia = (bool) (
                            $m->is_available
                            ?? $m->tersedia
                            ?? data_get($m, 'availability.available')
                            ?? true
                        );
                        $alasanStatus = $m->status_reason
                            ?? data_get($m, 'availability.reason')
                            ?? ($tersedia ? 'Sedang • Besar' : 'Tidak tersedia');
                    @endphp
                    <button type="button"
                            class="menu-card {{ $tersedia ? 'is-available' : 'is-unavailable' }}"
                            data-menu-id="{{ $m->id }}"
                            data-tersedia="{{ $tersedia ? '1' : '0' }}"
                            {{ $tersedia ? '' : 'disabled' }}>
                        <div class="menu-card-top">
                            <span class="menu-badge">Martabak</span>
                            @if ($tersedia)
                                <span class="status-tag ok">Tersedia</span>
                            @else
                                <span class="status-tag danger">Tidak Tersedia</span>
                            @endif
                        </div>
                        <div class="menu-title">{{ $m->nama ?? $m->nama_menu ?? 'Menu Martabak' }}</div>
                        <div class="menu-price">Rp {{ number_format($m->harga ?? 0, 0, ',', '.') }}</div>
                        <div class="menu-hint">{{ $alasanStatus }}</div>
                    </button>
                @empty
                    <div class="page-subtitle">Belum ada data menu martabak.</div>
                @endforelse
            </div>
        </div>

        {{-- Kanan: Keranjang & Selesaikan Pesanan --}}
        <div class="card cart-panel">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
                <strong>Keranjang Pesanan</strong>
                <span id="cart-count" class="pill">0 item</span>
            </div>

            <div id="cart-items" class="cart-items">
                <div class="cart-empty">Belum ada item di keranjang. Klik salah satu menu di kiri.</div>
            </div>

            <div class="total-box">
                <span>Estimasi Total Bayar</span>
                <strong>Rp <span id="totalPreview">0</span></strong>
            </div>

            <form method="POST" action="{{ route('transaksi.store') }}" id="trxForm">
                @csrf
                <div id="cart-hidden-inputs"></div>

                <button type="submit" id="btn-selesaikan" class="btn btn-primary" style="width:100%;" disabled>
                    Selesaikan Pesanan
                </button>
            </form>
        </div>
    </div>

    {{-- Overlay Pilih Ukuran Loyang --}}
    <div id="menu-modal"
         class="no-print"
         onclick="if (event.target === this) tutupMenuModal()"
         style="display:none; position:fixed; inset:0; z-index:999; background:rgba(38,22,10,0.55); backdrop-filter:blur(2px); align-items:center; justify-content:center; padding:20px;">
        <div style="width:100%; max-width:430px; background:#faf6ef; border:1px solid #eadfce; border-radius:14px; overflow:hidden; color:#2b1d12; box-shadow:0 20px 50px rgba(0,0,0,0.25);">
            <div style="display:flex; justify-content:space-between; align-items:center; padding:14px 18px; background:#fff; border-bottom:1px solid #eadfce;">
                <div>
                    <h3 id="modal-menu-nama" style="margin:0; font-size:17px;">Menu</h3>
                    <div id="modal-menu-base" style="font-size:12px; color:#6b5b4b;">Harga dasar</div>
                </div>
                <button type="button" onclick="tutupMenuModal()" class="btn btn-outline" style="padding:5px 10px;">Tutup</button>
            </div>

            <div style="padding:18px; display:grid; gap:14px;">
                <div>
                    <div style="font-size:13px; font-weight:700; margin-bottom:8px;">Ukuran Loyang</div>
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
                        <button type="button" id="size-sedang" onclick="pilihUkuran('Sedang')" class="size-btn is-active">
                            <strong>Sedang</strong>
                            <span id="price-sedang">Rp 0</span>
                        </button>
                        <button type="button" id="size-besar" onclick="pilihUkuran('Besar')" class="size-btn">
                            <strong>Besar</strong>
                            <span id="price-besar">Rp 0</span>
                        </button>
                    </div>
                </div>

                <div>
                    <div style="font-size:13px; font-weight:700; margin-bottom:6px;">Jumlah Loyang</div>
                    <div style="display:flex; gap:8px; align-items:center;">
                        <button type="button" onclick="ubahModalQty(-1)" class="btn btn-outline" style="padding:8px 14px;">-</button>
                        <input type="number" id="modal-qty" min="1" value="1" oninput="updateModalSubtotal()" class="input" style="text-align:center; font-weight:700;">
                        <button type="button" onclick="ubahModalQty(1)" class="btn btn-outline" style="padding:8px 14px;">+</button>
                    </div>
                </div>

                <div style="padding:12px 14px; border-radius:10px; background:#fff; border:1px solid #eadfce; display:flex; justify-content:space-between; align-items:center;">
                    <span>Subtotal Item</span>
                    <strong id="modal-subtotal" style="color:#c4730c; font-size:16px;">Rp 0</strong>
                </div>

                <button type="button" onclick="masukkanKeKeranjang()" class="btn btn-primary" style="width:100%;">
                    Masukkan ke Keranjang
                </button>
            </div>
        </div>
    </div>

    {{-- Overlay Struk Nomor Urut Antrean Pesanan (BELUM BAYAR) --}}
    <div id="antrean-overlay"
         class="no-print-backdrop"
         onclick="if (event.target === this) tutupAntreanOverlay()"
         style="display:{{ ($antreanData || $antreanFlash) ? 'flex' : 'none' }}; position:fixed; inset:0; z-index:1000; background:rgba(38,22,10,0.58); backdrop-filter:blur(2px); align-items:center; justify-content:center; padding:20px;">
        <div id="antrean-struk"
             style="width:100%; max-width:390px; max-height:90vh; overflow-y:auto; background:#fffdf9; border:1px solid #e2d4be; border-radius:14px; padding:20px 18px; color:#2b1d12; font-family:ui-monospace,SFMono-Regular,Menlo,Monaco,Consolas,monospace; box-shadow:0 22px 54px rgba(0,0,0,0.28);">
            <div style="text-align:center;">
                <div style="font-size:17px; font-weight:800; letter-spacing:1.2px;">SIMARTABAK</div>
                <div style="font-size:12px; color:#6b5b4b;">Martabak Pecenongan 78</div>
                <div style="margin-top:8px; display:inline-block; padding:3px 10px; border-radius:999px; background:#fef3c7; color:#92400e; font-size:11px; font-weight:800;">
                    BELUM BAYAR
                </div>
            </div>

            <div style="border-top:1px dashed #cbb89d; margin:12px 0;"></div>

            <div style="text-align:center;">
                <div style="font-size:11px; color:#6b5b4b;">NOMOR URUT ANTREAN</div>
                <div id="antrean-nomor" style="font-size:28px; font-weight:900; color:#c4730c; margin:4px 0;">
                    {{ $antreanData['nomor_antrean'] ?? (is_string($antreanFlash) ? $antreanFlash : 'Pesanan #1') }}
                </div>
            </div>

            <div id="antrean-meta" style="font-size:12px; display:grid; gap:4px; margin-top:10px;">
                @if (is_array($antreanData))
                    <div style="display:flex;justify-content:space-between;"><span>ID Transaksi</span><strong>#{{ $antreanData['id'] ?? '-' }}</strong></div>
                    <div style="display:flex;justify-content:space-between;"><span>Kode</span><span>{{ $antreanData['kode'] ?? '-' }}</span></div>
                    <div style="display:flex;justify-content:space-between;"><span>Kasir</span><span>{{ $antreanData['kasir'] ?? '-' }}</span></div>
                    <div style="display:flex;justify-content:space-between;"><span>Status Bayar</span><strong>BELUM BAYAR</strong></div>
                @endif
            </div>

            <div style="border-top:1px dashed #cbb89d; margin:12px 0;"></div>

            <div id="antrean-items" style="display:grid; gap:7px; font-size:12px;">
                @if (is_array($antreanData) && !empty($antreanData['items']))
                    @foreach ($antreanData['items'] as $it)
                        <div>
                            <div style="font-weight:700;">{{ $it['nama'] ?? 'Menu' }} ({{ $it['ukuran'] ?? 'Sedang' }})</div>
                            <div style="display:flex;justify-content:space-between;">
                                <span>{{ $it['qty'] ?? 1 }} x Rp {{ number_format($it['harga'] ?? 0, 0, ',', '.') }}</span>
                                <strong>Rp {{ number_format($it['subtotal'] ?? 0, 0, ',', '.') }}</strong>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>

            <div style="border-top:1px dashed #cbb89d; margin:12px 0;"></div>

            <div id="antrean-total" style="display:flex; justify-content:space-between; font-size:14px; font-weight:800;">
                <span>TOTAL</span>
                <span>Rp {{ number_format($antreanData['total'] ?? 0, 0, ',', '.') }}</span>
            </div>

            <div style="border-top:1px dashed #cbb89d; margin:12px 0;"></div>

            <div style="text-align:center; font-size:11px; color:#5c4b3c;">
                Simpan tiket antrean ini. Pembayaran dilakukan di kasir / riwayat.
            </div>

            <div class="no-print" style="display:flex; gap:8px; flex-wrap:wrap; margin-top:14px;">
                <button type="button" onclick="window.print()" class="btn btn-primary" style="flex:1;">
                    Cetak Antrean
                </button>
                <a id="antrean-link-bayar"
                   href="{{ $lastTrxId ? route('transaksi.index', ['bayar' => $lastTrxId]) : route('transaksi.index') }}"
                   class="btn btn-outline" style="flex:1;">
                    Bayar / Riwayat
                </a>
            </div>
            <button type="button" onclick="tutupAntreanOverlay()" class="link-action no-print" style="margin-top:10px; width:100%;">
                Input Pesanan Lain
            </button>
        </div>
    </div>

    <style>
        .kasir-layout {
            display:grid;
            grid-template-columns:minmax(0, 1.5fr) minmax(300px, 0.9fr);
            gap:20px;
            align-items:start;
        }
        .menu-grid {
            display:grid;
            grid-template-columns:repeat(auto-fill, minmax(185px, 1fr));
            gap:12px;
        }
        .menu-card {
            text-align:left;
            background:#fffdf9;
            border:1px solid #eadfce;
            border-radius:12px;
            padding:14px;
            cursor:pointer;
            color:#2b1d12;
            display:grid;
            gap:6px;
            transition:transform 0.12s ease, border-color 0.12s ease;
        }
        .menu-card:hover:not(:disabled) {
            transform:translateY(-2px);
            border-color:#d97706;
        }
        .menu-card.is-unavailable {
            background:#fff5f5;
            border-color:#ef4444;
            color:#7f1d1d;
            opacity:0.92;
            cursor:not-allowed;
            box-shadow:inset 0 0 0 1px rgba(239, 68, 68, 0.15);
        }
        .menu-card.is-unavailable:hover {
            transform:none;
            border-color:#dc2626;
        }
        .menu-card.is-unavailable .menu-badge {
            background:#fee2e2;
            color:#991b1b;
        }
        .menu-card.is-unavailable .menu-price,
        .menu-card.is-unavailable .menu-hint {
            color:#b91c1c;
        }
        .menu-card-top {
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:6px;
        }
        .menu-badge {
            font-size:11px;
            font-weight:700;
            color:#92400e;
            background:#fef3c7;
            padding:2px 8px;
            border-radius:999px;
        }
        .status-tag {
            font-size:11px;
            font-weight:700;
            padding:2px 8px;
            border-radius:999px;
            white-space:nowrap;
        }
        .status-tag.ok {
            background:#dcfce7;
            color:#166534;
            border:1px solid #86efac;
        }
        .status-tag.danger {
            background:#fee2e2;
            color:#991b1b;
            border:1px solid #fca5a5;
        }
        .menu-title { font-weight:800; font-size:14px; line-height:1.3; }
        .menu-price { font-size:13px; font-weight:700; color:#c4730c; }
        .menu-hint { font-size:11px; color:#6b5b4b; }
        .size-btn {
            border:1px solid #d6c7b2;
            background:#fff;
            border-radius:10px;
            padding:10px;
            cursor:pointer;
            display:grid;
            gap:2px;
            text-align:center;
            color:#2b1d12;
        }
        .size-btn span { font-size:12px; color:#6b5b4b; }
        .size-btn.is-active {
            border-color:#d97706;
            background:#fef3c7;
            color:#92400e;
        }
        .cart-panel { position:sticky; top:16px; }
        .cart-items {
            display:grid;
            gap:10px;
            max-height:360px;
            overflow-y:auto;
            margin-bottom:14px;
        }
        .cart-empty {
            padding:22px 12px;
            text-align:center;
            font-size:13px;
            color:#6b5b4b;
            border:1px dashed #eadfce;
            border-radius:10px;
        }
        .cart-row {
            border:1px solid #eadfce;
            background:#fffdf9;
            border-radius:10px;
            padding:10px 12px;
            display:grid;
            gap:6px;
        }
        .cart-row-head, .cart-row-foot {
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:8px;
        }
        .cart-row-head { font-size:13px; }
        .cart-row-foot { font-size:12px; }
        .total-box {
            padding:14px 18px;
            border-radius:10px;
            background:#faf4ec;
            border:1px solid #eddcc6;
            display:flex;
            justify-content:space-between;
            align-items:center;
            font-weight:700;
            margin-bottom:16px;
        }
        .total-box strong { color:#c4730c; font-size:19px; }
        @media (max-width:960px) {
            .kasir-layout { grid-template-columns:1fr; }
            .cart-panel { position:static; }
        }
        @media print {
            body * { visibility:hidden; }
            #antrean-struk, #antrean-struk * { visibility:visible; }
            .no-print-backdrop {
                position:static !important;
                background:transparent !important;
                padding:0 !important;
                display:block !important;
            }
            #antrean-struk {
                position:fixed;
                left:50%;
                top:0;
                transform:translateX(-50%);
                width:80mm;
                border:none !important;
                box-shadow:none !important;
            }
            .no-print { display:none !important; }
        }
    </style>

    <script>
        (function () {
            const menus = <?php echo json_encode($menuJson, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?>;
            const menuById = {};
            menus.forEach(function (m) { menuById[String(m.id)] = m; });

            let activeMenu = null;
            let activeSize = 'Sedang';
            let cart = [];

            function fmtRp(n) {
                return 'Rp ' + Math.round(Math.max(0, n)).toLocaleString('id-ID');
            }

            function hargaPerUkuran(basePrice, size) {
                const raw = size === 'Besar' ? basePrice * 1.35 : basePrice;
                return Math.round(raw / 500) * 500;
            }

            function getNextQueueNumber() {
                const todayKey = new Date().toISOString().slice(0, 10);
                const storageKey = 'simartabak_antrean_' + todayKey;
                const nextNo = (parseInt(localStorage.getItem(storageKey) || '0', 10) || 0) + 1;
                localStorage.setItem(storageKey, String(nextNo));
                return nextNo;
            }

            function formatNow() {
                const d = new Date();
                const pad = function (n) { return String(n).padStart(2, '0'); };
                return d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate()) + ' ' +
                    pad(d.getHours()) + ':' + pad(d.getMinutes()) + ':' + pad(d.getSeconds());
            }

            window.pilihUkuran = function (size) {
                activeSize = size;
                document.getElementById('size-sedang').classList.toggle('is-active', size === 'Sedang');
                document.getElementById('size-besar').classList.toggle('is-active', size === 'Besar');
                updateModalSubtotal();
            };

            window.ubahModalQty = function (delta) {
                const inp = document.getElementById('modal-qty');
                inp.value = Math.max(1, (parseInt(inp.value, 10) || 1) + delta);
                updateModalSubtotal();
            };

            window.updateModalSubtotal = function () {
                if (!activeMenu) return;
                const qty = Math.max(1, parseInt(document.getElementById('modal-qty').value, 10) || 1);
                const unitPrice = hargaPerUkuran(activeMenu.harga, activeSize);
                document.getElementById('modal-subtotal').textContent = fmtRp(unitPrice * qty);
            };

            window.bukaMenuModal = function (menuId) {
                const m = menuById[String(menuId)];
                if (!m || !m.tersedia) return;
                activeMenu = m;
                activeSize = 'Sedang';
                document.getElementById('modal-menu-nama').textContent = m.nama;
                document.getElementById('modal-menu-base').textContent = 'Harga dasar: ' + fmtRp(m.harga);
                document.getElementById('price-sedang').textContent = fmtRp(hargaPerUkuran(m.harga, 'Sedang'));
                document.getElementById('price-besar').textContent = fmtRp(hargaPerUkuran(m.harga, 'Besar'));
                document.getElementById('modal-qty').value = 1;
                pilihUkuran('Sedang');
                document.getElementById('menu-modal').style.display = 'flex';
            };

            window.tutupMenuModal = function () {
                document.getElementById('menu-modal').style.display = 'none';
                activeMenu = null;
            };

            window.masukkanKeKeranjang = function () {
                if (!activeMenu || !activeMenu.tersedia) return;
                const qty = Math.max(1, parseInt(document.getElementById('modal-qty').value, 10) || 1);
                const unitPrice = hargaPerUkuran(activeMenu.harga, activeSize);
                const key = activeMenu.id + '|' + activeSize;

                const existing = cart.find(function (it) { return it.key === key; });
                if (existing) {
                    existing.qty += qty;
                } else {
                    cart.push({
                        key: key,
                        menu_id: activeMenu.id,
                        nama: activeMenu.nama,
                        ukuran: activeSize,
                        harga: unitPrice,
                        qty: qty,
                    });
                }

                renderCart();
                tutupMenuModal();
            };

            window.ubahQtyCart = function (index, delta) {
                if (!cart[index]) return;
                cart[index].qty += delta;
                if (cart[index].qty <= 0) cart.splice(index, 1);
                renderCart();
            };

            window.hapusItemCart = function (index) {
                cart.splice(index, 1);
                renderCart();
            };

            function renderCart() {
                const listEl = document.getElementById('cart-items');
                const hiddenEl = document.getElementById('cart-hidden-inputs');
                const previewEl = document.getElementById('totalPreview');
                const countEl = document.getElementById('cart-count');
                const btnEl = document.getElementById('btn-selesaikan');

                if (!cart.length) {
                    listEl.innerHTML = '<div class="cart-empty">Belum ada item di keranjang. Klik salah satu menu di kiri.</div>';
                    hiddenEl.innerHTML = '';
                    previewEl.textContent = '0';
                    countEl.textContent = '0 item';
                    btnEl.disabled = true;
                    return;
                }

                let total = 0;
                let totalQty = 0;
                let html = '';
                let inputs = '';

                cart.forEach(function (it, idx) {
                    const sub = it.harga * it.qty;
                    total += sub;
                    totalQty += it.qty;

                    html += '<div class="cart-row">' +
                        '<div class="cart-row-head"><strong>' + it.nama + '</strong><strong>' + fmtRp(sub) + '</strong></div>' +
                        '<div class="cart-row-foot">' +
                        '<span class="page-subtitle">Loyang: ' + it.ukuran + ' • ' + fmtRp(it.harga) + '</span>' +
                        '<div style="display:flex;gap:4px;align-items:center;">' +
                        '<button type="button" class="btn btn-outline" style="padding:2px 8px;" onclick="ubahQtyCart(' + idx + ', -1)">-</button>' +
                        '<strong>' + it.qty + '</strong>' +
                        '<button type="button" class="btn btn-outline" style="padding:2px 8px;" onclick="ubahQtyCart(' + idx + ', 1)">+</button>' +
                        '<button type="button" class="link-action danger" onclick="hapusItemCart(' + idx + ')">Hapus</button>' +
                        '</div></div></div>';

                    inputs += '<input type="hidden" name="items[' + idx + '][menu_id]" value="' + it.menu_id + '">' +
                        '<input type="hidden" name="items[' + idx + '][ukuran_loyang]" value="' + it.ukuran + '">' +
                        '<input type="hidden" name="items[' + idx + '][qty]" value="' + it.qty + '">';
                });

                listEl.innerHTML = html;
                hiddenEl.innerHTML = inputs;
                previewEl.textContent = Math.round(total).toLocaleString('id-ID');
                countEl.textContent = totalQty + ' item';
                btnEl.disabled = false;
            }

            window.tutupAntreanOverlay = function () {
                document.getElementById('antrean-overlay').style.display = 'none';
            };

            const trxForm = document.getElementById('trxForm');
            const riwayatBaseUrl = <?php echo json_encode(route('transaksi.index')); ?>;
            const csrfToken = <?php echo json_encode(csrf_token()); ?>;
            const kasirNama = <?php echo json_encode(auth()->user()->name ?? '-'); ?>;

            function renderAntreanOverlay(data) {
                const queueNo = getNextQueueNumber();
                const nomorLabel = data.nomor_antrean || ('Pesanan #' + queueNo);
                document.getElementById('antrean-nomor').textContent = nomorLabel;

                const idText = data.id ? ('#' + data.id) : ('#' + queueNo);
                const kodeText = data.kode || ('TRX-ANT-' + queueNo);
                const tanggalText = data.tanggal || formatNow();

                const metaRows = [
                    ['ID Transaksi', '<strong>' + idText + '</strong>'],
                    ['Kode', kodeText],
                    ['Tanggal', tanggalText],
                    ['Kasir', data.kasir || '-'],
                    ['Status Bayar', '<strong>BELUM BAYAR</strong>'],
                ];
                document.getElementById('antrean-meta').innerHTML = metaRows.map(function (r) {
                    return '<div style="display:flex;justify-content:space-between;gap:10px;"><span>' + r[0] + '</span><span>' + r[1] + '</span></div>';
                }).join('');

                const items = Array.isArray(data.items) && data.items.length ? data.items : cart;
                document.getElementById('antrean-items').innerHTML = items.map(function (it) {
                    const qty = it.qty || 1;
                    const harga = it.harga || 0;
                    const sub = it.subtotal != null ? it.subtotal : (qty * harga);
                    const ukuran = it.ukuran || it.ukuran_loyang || 'Sedang';
                    return '<div>' +
                        '<div style="font-weight:700;">' + (it.nama || 'Menu') + ' (' + ukuran + ')</div>' +
                        '<div style="display:flex;justify-content:space-between;gap:10px;">' +
                        '<span>' + qty + ' x ' + fmtRp(harga) + '</span>' +
                        '<strong>' + fmtRp(sub) + '</strong>' +
                        '</div></div>';
                }).join('');

                const total = data.total != null ? data.total : cart.reduce(function (s, i) { return s + (i.harga * i.qty); }, 0);
                document.getElementById('antrean-total').innerHTML =
                    '<span>TOTAL</span><span>' + fmtRp(total) + '</span>';

                const bayarLink = document.getElementById('antrean-link-bayar');
                bayarLink.href = data.id
                    ? (riwayatBaseUrl + '?bayar=' + encodeURIComponent(data.id))
                    : riwayatBaseUrl;

                document.getElementById('antrean-overlay').style.display = 'flex';
            }

            if (trxForm) {
                trxForm.addEventListener('submit', function (e) {
                    if (!cart.length) {
                        e.preventDefault();
                        return;
                    }

                    e.preventDefault();
                    const btn = document.getElementById('btn-selesaikan');
                    const oldText = btn.textContent;
                    btn.disabled = true;
                    btn.textContent = 'Menyimpan...';

                    const snapshotCart = cart.map(function (it) { return Object.assign({}, it); });

                    fetch(trxForm.action, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        },
                        body: new FormData(trxForm)
                    })
                    .then(async function (res) {
                        const payload = await res.json().catch(function () { return {}; });
                        if (!res.ok) {
                            throw new Error(payload.message || 'Gagal menyimpan pesanan.');
                        }
                        return payload;
                    })
                    .then(function (payload) {
                        const trx = payload.transaksi || payload;
                        renderAntreanOverlay({
                            id: trx.id,
                            kode: trx.kode_transaksi || trx.kode,
                            nomor_antrean: trx.nomor_antrean,
                            tanggal: trx.tanggal,
                            kasir: trx.kasir || kasirNama,
                            total: trx.total_bayar ?? trx.total,
                            items: trx.items || snapshotCart,
                        });
                        cart = [];
                        renderCart();
                    })
                    .catch(function (err) {
                        alert(err.message || 'Terjadi kesalahan saat menyimpan pesanan.');
                        renderCart();
                    })
                    .finally(function () {
                        btn.textContent = oldText;
                    });
                });
            }

            document.querySelectorAll('.menu-card[data-menu-id]').forEach(function (card) {
                card.addEventListener('click', function () {
                    if (card.dataset.tersedia !== '1') return;
                    window.bukaMenuModal(card.dataset.menuId);
                });
            });

            renderCart();
        })();
    </script>
@endsection