<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DailyQuota;
use Illuminate\Http\Request;

class QuotaController extends Controller
{
    public function index()
    {
        $quotas = DailyQuota::orderBy('tanggal')->paginate(15);

        return view('admin.quotas.index', compact('quotas'));
    }

    public function create()
    {
        return view('admin.quotas.create');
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

    public function edit(DailyQuota $quota)
    {
        return view('admin.quotas.edit', compact('quota'));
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