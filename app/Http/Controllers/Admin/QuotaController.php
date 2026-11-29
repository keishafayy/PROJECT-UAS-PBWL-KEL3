<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DailyQuota;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class QuotaController extends Controller
{
    public function index(): Response
    {
        $quotas = DailyQuota::orderBy('tanggal')->paginate(15);

        return Inertia::render('Admin/Quotas/Index', [
            'quotas' => $quotas,
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Quotas/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => ['required', 'date', 'unique:daily_quotas,tanggal'],
            'kuota' => ['required', 'integer', 'min:1'],
        ]);

        DailyQuota::create([
            'tanggal' => $validated['tanggal'],
            'kuota' => $validated['kuota'],
            'terpakai' => 0,
        ]);

        return redirect()->route('admin.quotas.index')
            ->with('success', 'Kuota harian berhasil ditambahkan.');
    }

    public function edit(DailyQuota $quota): Response
    {
        return Inertia::render('Admin/Quotas/Edit', [
            'quota' => $quota,
        ]);
    }

    public function update(Request $request, DailyQuota $quota)
    {
        $validated = $request->validate([
            'tanggal' => ['required', 'date', 'unique:daily_quotas,tanggal,' . $quota->id],
            'kuota' => ['required', 'integer', 'min:' . $quota->terpakai],
        ]);

        $quota->update([
            'tanggal' => $validated['tanggal'],
            'kuota' => $validated['kuota'],
        ]);

        return redirect()->route('admin.quotas.index')
            ->with('success', 'Kuota harian berhasil diperbarui.');
    }

    public function destroy(DailyQuota $quota)
    {
        if ($quota->terpakai > 0) {
            return back()->withErrors([
                'error' => 'Kuota yang sudah terpakai pesanan tidak dapat dihapus.',
            ]);
        }

        $quota->delete();

        return redirect()->route('admin.quotas.index')
            ->with('success', 'Kuota harian berhasil dihapus.');
    }
}
