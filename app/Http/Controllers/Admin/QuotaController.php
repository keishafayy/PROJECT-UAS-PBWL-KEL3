<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreQuotaRequest;
use App\Http\Requests\Admin\UpdateQuotaRequest;
use App\Http\Requests\Admin\UpsertQuotaRequest;
use App\Models\DailyQuota;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class QuotaController extends Controller
{
    public function index(Request $request): Response
    {
        $bulan = $request->input('bulan', now()->format('Y-m'));
        if (! preg_match('/^\d{4}-\d{2}$/', (string) $bulan)) {
            $bulan = now()->format('Y-m');
        }

        $start = Carbon::createFromFormat('Y-m-d', "{$bulan}-01")->startOfMonth();
        $end = $start->copy()->endOfMonth();

        $monthQuotas = DailyQuota::whereBetween('tanggal', [$start->toDateString(), $end->toDateString()])
            ->orderBy('tanggal')
            ->get()
            ->map(fn ($q) => [
                'id' => $q->id,
                'tanggal' => $q->tanggal->toDateString(),
                'kuota' => $q->kuota,
                'terpakai' => $q->terpakai,
                'sisa' => $q->sisaKuota(),
            ])
            ->values();

        $quotas = DailyQuota::orderBy('tanggal')->paginate(15)->withQueryString();

        return Inertia::render('Admin/Quotas/Index', [
            'quotas' => $quotas,
            'monthQuotas' => $monthQuotas,
            'bulan' => $bulan,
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

    public function upsert(UpsertQuotaRequest $request)
    {
        $validated = $request->validated();

        $existing = DailyQuota::whereDate('tanggal', $validated['tanggal'])->first();
        if ($existing) {
            if ((int) $validated['kuota'] < $existing->terpakai) {
                return back()->withErrors([
                    'kuota' => "Kuota tidak boleh kurang dari jumlah yang sudah terpakai ({$existing->terpakai}).",
                ]);
            }
            $existing->update(['kuota' => $validated['kuota']]);
            $message = 'Kuota harian berhasil diperbarui.';
        } else {
            DailyQuota::create([
                'tanggal' => $validated['tanggal'],
                'kuota' => $validated['kuota'],
                'terpakai' => 0,
            ]);
            $message = 'Kuota harian berhasil ditetapkan.';
        }

        return back()->with('success', $message);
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
