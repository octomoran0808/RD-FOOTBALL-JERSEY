<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\UploadPaymentRequest;
use App\Models\Order;
use App\Models\Payment;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class PaymentController extends Controller
{
    public function __construct(private readonly PaymentService $paymentService)
    {
    }

    public function show(Request $request, Order $order): View
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        $order->load(['items', 'payment', 'shipping']);
        $paymentMethods = Payment::METHODS;

        return view('user.payment', compact('order', 'paymentMethods'));
    }

    public function upload(UploadPaymentRequest $request, Order $order): RedirectResponse
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        try {
            $this->paymentService->uploadProof(
                $order,
                $request->validated(),
                $request->file('proof_image')
            );

            return redirect()->route('orders.show', $order)
                ->with('success', 'Bukti pembayaran berhasil diunggah dan sedang menunggu verifikasi admin.');
        } catch (Throwable $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function showProof(Request $request, Order $order): StreamedResponse
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        $proof = $order->payment?->proof_image;
        abort_unless($proof && Storage::disk('local')->exists($proof), 404);

        return Storage::disk('local')->response($proof);
    }
}
