<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreQuotaRequest;
use App\Http\Requests\Admin\UpdateQuotaRequest;
use App\Models\DailyQuota;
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

    public function store(StoreQuotaRequest $request)
    {
        $validated = $request->validated();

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

    public function update(UpdateQuotaRequest $request, DailyQuota $quota)
    {
        $validated = $request->validated();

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
