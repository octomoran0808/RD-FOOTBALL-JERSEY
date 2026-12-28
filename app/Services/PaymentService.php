<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class PaymentService
{
    public function uploadProof(Order $order, array $data, UploadedFile $file): Payment
    {
        return DB::transaction(function () use ($order, $data, $file) {
            $order = Order::with('payment')->lockForUpdate()->findOrFail($order->id);
            $payment = $order->payment;

            if (! $payment) {
                throw new RuntimeException('Data pembayaran tidak ditemukan.');
            }

            if ($order->status === 'dibatalkan' || $payment->status === 'berhasil') {
                throw new RuntimeException('Pesanan ini tidak lagi menerima unggahan bukti pembayaran.');
            }

            if ($payment->proof_image && Storage::disk('local')->exists($payment->proof_image)) {
                Storage::disk('local')->delete($payment->proof_image);
            }

            $path = $file->store('payment-proofs', 'local');

            $payment->update([
                'payment_method' => $data['payment_method'] ?? $payment->payment_method,
                'sender_name' => $data['sender_name'],
                'sender_account' => $data['sender_account'],
                'proof_image' => $path,
                'status' => 'menunggu_verifikasi',
                'rejection_reason' => null,
                'uploaded_at' => now(),
            ]);

            $order->update([
                'status' => 'menunggu_verifikasi',
            ]);

            return $payment->fresh();
        });
    }

    public function verify(Order $order, User $admin, string $decision, ?string $rejectionReason = null): void
    {
        DB::transaction(function () use ($order, $admin, $decision, $rejectionReason) {
            $order = Order::with(['payment', 'shipping'])->lockForUpdate()->findOrFail($order->id);
            $payment = $order->payment;

            if (! $payment) {
                throw new RuntimeException('Data pembayaran tidak ditemukan.');
            }

            if ($order->status === 'dibatalkan') {
                throw new RuntimeException('Pesanan sudah dibatalkan sehingga tidak dapat diverifikasi.');
            }

            if ($payment->status === 'berhasil') {
                throw new RuntimeException('Pembayaran ini sudah diverifikasi sebelumnya.');
            }

            if ($decision === 'approve') {
                $payment->update([
                    'status' => 'berhasil',
                    'rejection_reason' => null,
                    'verified_by' => $admin->id,
                    'verified_at' => now(),
                ]);

                $order->update([
                    'status' => 'diproses',
                ]);

                if ($order->shipping && $order->shipping->status === 'belum_dikirim') {
                    $order->shipping->update(['status' => 'belum_dikirim']);
                }

                return;
            }

            if ($decision === 'reject') {
                $payment->update([
                    'status' => 'ditolak',
                    'rejection_reason' => $rejectionReason ?: 'Bukti pembayaran tidak valid atau nominal tidak sesuai.',
                    'verified_by' => $admin->id,
                    'verified_at' => now(),
                ]);

                $order->update([
                    'status' => 'menunggu_pembayaran',
                ]);

                return;
            }

            throw new RuntimeException('Keputusan verifikasi tidak dikenali.');
        });
    }
}
