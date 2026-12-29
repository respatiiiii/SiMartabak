<?php

namespace App\Services;

use App\Models\Transaksi;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class MidtransService
{
    public function createQrisSnapToken(Transaksi $transaksi, string $orderId): string
    {
        $serverKey = config('services.midtrans.server_key');
        if (empty($serverKey)) {
            throw new RuntimeException('MIDTRANS_SERVER_KEY belum diatur di .env.');
        }

        $payload = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => (int) round((float) $transaksi->total_bayar),
            ],
            'customer_details' => [
                'first_name' => $transaksi->user->name ?? 'Kasir SiMartabak',
                'email' => $transaksi->user->email ?? 'kasir@simartabak.local',
            ],
        ];

        $response = Http::withBasicAuth($serverKey, '')
            ->acceptJson()
            ->post('https://app.sandbox.midtrans.com/snap/v1/transactions', $payload);

        if ($response->failed()) {
            $msg = $response->json('error_messages.0') ?? $response->body();
            throw new RuntimeException('Gagal membuat QRIS Midtrans: ' . $msg);
        }

        $token = $response->json('token');
        if (empty($token)) {
            throw new RuntimeException('Snap token tidak diterima dari Midtrans.');
        }

        return $token;
    }

    public function getTransactionStatus(string $orderId): ?string
    {
        $serverKey = config('services.midtrans.server_key');
        if (empty($serverKey)) {
            return null;
        }

        $response = Http::withBasicAuth($serverKey, '')
            ->acceptJson()
            ->get("https://api.sandbox.midtrans.com/v2/{$orderId}/status");

        if ($response->failed()) {
            return null;
        }

        return $response->json('transaction_status');
    }
}