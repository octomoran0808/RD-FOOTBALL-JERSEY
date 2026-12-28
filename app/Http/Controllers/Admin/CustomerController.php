<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::where('role', 'user')
            ->withCount('orders')
            ->withSum(['orders as total_spent' => function ($q) {
                $q->where('status', '!=', 'dibatalkan')
                    ->whereHas('payment', fn ($pq) => $pq->where('status', 'berhasil'));
            }], 'total_amount');

        if ($request->filled('search')) {
            $search = $request->string('search')->trim();
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $customers = $query->latest()->paginate(12)->withQueryString();

        return view('admin.customers.index', compact('customers'));
    }

    public function show(User $customer): View
    {
        abort_unless($customer->isUser(), 404);

        $customer->load([
            'addresses',
            'orders' => fn ($q) => $q->with(['payment', 'shipping'])->latest(),
        ]);

        return view('admin.customers.show', compact('customer'));
    }

    public function toggleStatus(User $customer): RedirectResponse
    {
        abort_unless($customer->isUser(), 404);

        $customer->update(['is_active' => ! $customer->is_active]);

        return back()->with('success', 'Status akun pelanggan berhasil diperbarui.');
    }
}
