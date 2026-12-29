<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class PembayaranTransaksiController extends Controller
{
    public function __construct(private readonly MidtransService $midtrans) {}

    public function show(Transaksi $transaksi)
    {
        $transaksi->load('details.menu', 'user');

        return view('transaksi.bayar', [
            'transaksi' => $transaksi,
            'clientKey' => config('services.midtrans.client_key'),
        ]);
    }

    public function bayarCash(Request $request, Transaksi $transaksi)
    {
        if ($transaksi->status === 'batal') {
            return back()->withErrors(['pembayaran' => 'Transaksi yang dibatalkan tidak bisa dibayar.']);
        }

        $total = (float) $transaksi->total_bayar;

        $data = $request->validate([
            'uang_diterima' => ['required', 'numeric', 'min:' . $total],
        ], [
            'uang_diterima.min' => 'Uang diterima harus lebih besar atau sama dengan total pesanan.',
        ]);

        $uangDiterima = (float) $data['uang_diterima'];
        $kembalian = max(0, $uangDiterima - $total);

        DB::transaction(function () use ($transaksi, $uangDiterima, $kembalian) {
            $transaksi->update([
                'metode_pembayaran' => 'cash',
                'status_pembayaran' => 'lunas',
                'uang_diterima' => $uangDiterima,
                'kembalian' => $kembalian,
                'status' => 'selesai',
                'paid_at' => now(),
            ]);
        });

        return redirect()
            ->route('transaksi.show', $transaksi)
            ->with('success', 'Pembayaran cash berhasil. Kembalian: Rp ' . number_format($kembalian, 0, ',', '.'));
    }

    public function buatQris(Request $request, Transaksi $transaksi)
    {
        if ($transaksi->status === 'batal') {
            $msg = 'Transaksi yang dibatalkan tidak bisa dibuatkan QRIS.';
            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => $msg], 422)
                : back()->withErrors(['pembayaran' => $msg]);
        }

        if ($transaksi->status_pembayaran === 'lunas') {
            $redirect = route('transaksi.show', $transaksi);
            return $request->expectsJson()
                ? response()->json(['ok' => true, 'already_paid' => true, 'redirect' => $redirect])
                : redirect()->route('transaksi.show', $transaksi)->with('success', 'Transaksi ini sudah lunas.');
        }

        $orderId = ($transaksi->snap_token && $transaksi->midtrans_order_id)
            ? $transaksi->midtrans_order_id
            : ($transaksi->kode_transaksi . '-' . time());

        try {
            $snapToken = $this->midtrans->createQrisSnapToken($transaksi, $orderId);
        } catch (Throwable $e) {
            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => $e->getMessage()], 422)
                : back()->withErrors(['pembayaran' => $e->getMessage()]);
        }

        $transaksi->update([
            'metode_pembayaran' => 'qris',
            'status_pembayaran' => 'pending',
            'midtrans_order_id' => $orderId,
            'snap_token' => $snapToken,
            'kembalian' => 0,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'snap_token' => $snapToken,
                'order_id' => $orderId,
            ]);
        }

        return back()->with('success', 'QRIS Midtrans siap discan.');
    }

    public function konfirmasiQris(Transaksi $transaksi)
    {
        if ($transaksi->status_pembayaran === 'lunas') {
            return response()->json([
                'ok' => true,
                'redirect' => route('transaksi.show', $transaksi),
            ]);
        }

        if (empty($transaksi->midtrans_order_id)) {
            return response()->json(['ok' => false, 'message' => 'Order ID Midtrans belum ada.'], 422);
        }

        $status = $this->midtrans->getTransactionStatus($transaksi->midtrans_order_id);
        if (in_array($status, ['settlement', 'capture'], true)) {
            $transaksi->update([
                'metode_pembayaran' => 'qris',
                'status_pembayaran' => 'lunas',
                'status' => 'selesai',
                'paid_at' => now(),
            ]);

            return response()->json([
                'ok' => true,
                'redirect' => route('transaksi.show', $transaksi),
            ]);
        }

        return response()->json([
            'ok' => false,
            'message' => 'Status QRIS masih: ' . ($status ?? 'pending'),
        ], 422);
    }

    public function callback(Request $request)
    {
        $serverKey = (string) config('services.midtrans.server_key');
        $orderId = (string) $request->input('order_id');
        $statusCode = (string) $request->input('status_code');
        $grossAmount = (string) $request->input('gross_amount');
        $signatureKey = (string) $request->input('signature_key');

        $expected = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);
        if (!hash_equals($expected, $signatureKey)) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $transaksi = Transaksi::where('midtrans_order_id', $orderId)->first();
        if (! $transaksi) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        $txStatus = (string) $request->input('transaction_status');
        if (in_array($txStatus, ['settlement', 'capture'], true)) {
            $transaksi->update([
                'status_pembayaran' => 'lunas',
                'status' => 'selesai',
                'paid_at' => now(),
            ]);
        } elseif (in_array($txStatus, ['expire', 'cancel', 'deny'], true)) {
            $transaksi->update(['status_pembayaran' => 'gagal']);
        }

        return response()->json(['message' => 'OK']);
    }
}