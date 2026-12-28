<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ClubRequest;
use App\Models\Club;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ClubController extends Controller
{
    public function index(Request $request): View
    {
        $query = Club::withCount('products');

        if ($request->filled('search')) {
            $search = $request->string('search')->trim();
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('country', 'like', "%{$search}%")
                    ->orWhere('league', 'like', "%{$search}%");
            });
        }

        if ($request->filled('type')) {
            $query->where('type', $request->string('type'));
        }

        $clubs = $query->orderBy('name')->paginate(10)->withQueryString();

        return view('admin.clubs.index', compact('clubs'));
    }

    public function store(ClubRequest $request): RedirectResponse
    {
        $slug = Str::slug($request->string('name'));
        if (Club::where('slug', $slug)->exists()) {
            $slug .= '-' . strtolower(Str::random(4));
        }

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('clubs', 'public');
        }

        Club::create([
            'name' => $request->string('name')->trim(),
            'slug' => $slug,
            'type' => $request->string('type'),
            'country' => $request->string('country')->trim(),
            'league' => $request->input('league'),
            'logo' => $logoPath,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.clubs.index')->with('success', 'Data klub / tim nasional berhasil ditambahkan.');
    }

    public function update(ClubRequest $request, Club $club): RedirectResponse
    {
        $logoPath = $club->logo;
        if ($request->hasFile('logo')) {
            if ($club->logo && ! str_starts_with($club->logo, 'images/') && Storage::disk('public')->exists($club->logo)) {
                Storage::disk('public')->delete($club->logo);
            }
            $logoPath = $request->file('logo')->store('clubs', 'public');
        }

        $club->update([
            'name' => $request->string('name')->trim(),
            'type' => $request->string('type'),
            'country' => $request->string('country')->trim(),
            'league' => $request->input('league'),
            'logo' => $logoPath,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.clubs.index')->with('success', 'Data klub / tim nasional berhasil diperbarui.');
    }

    public function destroy(Club $club): RedirectResponse
    {
        if ($club->products()->exists()) {
            return redirect()->route('admin.clubs.index')
                ->with('error', 'Data klub tidak dapat dihapus karena masih terhubung dengan produk.');
        }

        if ($club->logo && ! str_starts_with($club->logo, 'images/') && Storage::disk('public')->exists($club->logo)) {
            Storage::disk('public')->delete($club->logo);
        }

        $club->delete();

        return redirect()->route('admin.clubs.index')->with('success', 'Data klub / tim nasional berhasil dihapus.');
    }
}
