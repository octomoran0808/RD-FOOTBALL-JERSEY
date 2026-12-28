<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PaymentVerifyRequest;
use App\Models\Payment;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class PaymentVerificationController extends Controller
{
    public function __construct(private readonly PaymentService $paymentService)
    {
    }

    public function index(Request $request): View
    {
        $query = Payment::with(['order.user', 'verifier']);

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->trim();
            $query->whereHas('order', function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$search}%"));
            });
        }

        $payments = $query->orderByRaw("CASE status
                WHEN 'menunggu_verifikasi' THEN 1
                WHEN 'menunggu_pembayaran' THEN 2
                WHEN 'ditolak' THEN 3
                WHEN 'berhasil' THEN 4
                ELSE 5 END")
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $statuses = Payment::STATUS_LABELS;

        return view('admin.payments.index', compact('payments', 'statuses'));
    }

    public function verify(PaymentVerifyRequest $request, Payment $payment): RedirectResponse
    {
        try {
            $this->paymentService->verify(
                $payment->order,
                $request->user(),
                $request->string('decision'),
                $request->input('rejection_reason')
            );

            $msg = $request->string('decision') === 'approve'
                ? 'Pembayaran disetujui. Status pesanan diubah menjadi Diproses.'
                : 'Pembayaran ditolak. Pelanggan dapat mengunggah ulang bukti pembayaran.';

            return back()->with('success', $msg);
        } catch (Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function showProof(Payment $payment): StreamedResponse
    {
        abort_unless($payment->proof_image && Storage::disk('local')->exists($payment->proof_image), 404);

        return Storage::disk('local')->response($payment->proof_image);
    }
}
