
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan Martabak</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #33251e;
        }

        h1 {
            text-align: center;
            color: #713d24;
            margin-bottom: 5px;
        }

        .subtitle {
            text-align: center;
            margin-bottom: 25px;
        }

        .summary {
            width: 100%;
            margin-bottom: 20px;
        }

        .summary td {
            border: 1px solid #ddd;
            padding: 10px;
            width: 50%;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
        }

        table.data th {
            background-color: #713d24;
            color: white;
            padding: 8px;
            text-align: left;
        }

        table.data td {
            border: 1px solid #ddd;
            padding: 7px;
        }

        .footer {
            margin-top: 25px;
            text-align: right;
            font-size: 9px;
        }
    </style>
</head>

<body>

    <h1>LAPORAN PENJUALAN</h1>

    <div class="subtitle">
        Martabak Pecenongan 78<br>
        Periode:
        {{ \Carbon\Carbon::parse($tanggalMulai)->format('d/m/Y') }}
        sampai
        {{ \Carbon\Carbon::parse($tanggalAkhir)->format('d/m/Y') }}
    </div>

    <table class="summary">
        <tr>
            <td>
                <strong>Total Pendapatan</strong><br><br>
                Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
            </td>

            <td>
                <strong>Jumlah Transaksi Selesai</strong><br><br>
                {{ number_format($jumlahTransaksi, 0, ',', '.') }}
            </td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th>No.</th>
                <th>Kode Transaksi</th>
                <th>Tanggal</th>
                <th>Staf</th>
                <th>Total Pembayaran</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($transaksis as $index => $transaksi)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $transaksi->kode_transaksi }}</td>
                    <td>
                        {{ \Carbon\Carbon::parse($transaksi->tanggal)->format('d/m/Y H:i') }}
                    </td>
                    <td>{{ $transaksi->user->name ?? '-' }}</td>
                    <td>
                        Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}
                    </td>
                    <td>Selesai</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center;">
                        Tidak ada transaksi pada periode ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada:
        {{ now()->format('d/m/Y H:i') }}
    </div>

</body>
</html>
