<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Asset;
use App\Models\AssetLoan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LoanController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $loans = AssetLoan::with(['asset', 'borrower', 'approver'])
            // Staff hanya melihat riwayat miliknya sendiri.
            ->when($user->hasRole('staff'), fn ($q) => $q->where('user_id', $user->id))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.$request->q.'%';
                $q->where(fn ($w) => $w
                    ->whereHas('asset', fn ($a) => $a->where('name', 'like', $term)->orWhere('code', 'like', $term))
                    ->orWhereHas('borrower', fn ($u) => $u->where('name', 'like', $term)));
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('loans.index', compact('loans'));
    }

    public function create(): View
    {
        $assets = Asset::withBorrowed()->where('status', 'available')->orderBy('name')->get()
            ->filter(fn ($a) => $a->available_quantity > 0);

        return view('loans.create', compact('assets'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'asset_id' => ['required', 'exists:assets,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'loan_date' => ['required', 'date', 'after_or_equal:today'],
            'due_date' => ['required', 'date', 'after_or_equal:loan_date'],
            'purpose' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $asset = Asset::withBorrowed()->findOrFail($data['asset_id']);

        if ($data['quantity'] > $asset->available_quantity) {
            return back()->withInput()->withErrors([
                'quantity' => "Jumlah melebihi stok tersedia ({$asset->available_quantity} unit).",
            ]);
        }

        $loan = AssetLoan::create($data + ['user_id' => $request->user()->id, 'status' => 'pending']);
        ActivityLog::record('loan', "Mengajukan peminjaman {$asset->name} ({$loan->quantity} unit)");

        return redirect()->route('loans.index')->with('success', 'Pengajuan peminjaman berhasil dikirim dan menunggu persetujuan Admin.');
    }

    public function approve(AssetLoan $loan): RedirectResponse
    {
        if ($loan->status !== 'pending') {
            return back()->with('error', 'Pengajuan ini sudah diproses.');
        }

        try {
            DB::transaction(function () use ($loan) {
                $asset = Asset::lockForUpdate()->withBorrowed()->findOrFail($loan->asset_id);

                if ($loan->quantity > $asset->available_quantity) {
                    throw new \RuntimeException("Stok tidak mencukupi. Tersedia: {$asset->available_quantity} unit.");
                }

                $loan->update([
                    'status' => 'borrowed',
                    'approved_by' => auth()->id(),
                    'approved_at' => now(),
                ]);
                ActivityLog::record('loan', "Menyetujui peminjaman {$asset->name} oleh {$loan->borrower->name}");
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Peminjaman disetujui.');
    }

    public function reject(AssetLoan $loan): RedirectResponse
    {
        if ($loan->status !== 'pending') {
            return back()->with('error', 'Pengajuan ini sudah diproses.');
        }

        $loan->update(['status' => 'rejected', 'approved_by' => auth()->id(), 'approved_at' => now()]);
        ActivityLog::record('loan', "Menolak peminjaman {$loan->asset->name} oleh {$loan->borrower->name}");

        return back()->with('success', 'Pengajuan peminjaman ditolak.');
    }

    public function returnAsset(Request $request, AssetLoan $loan): RedirectResponse
    {
        $user = $request->user();

        // Staff hanya boleh mengembalikan pinjamannya sendiri.
        if ($user->hasRole('staff') && $loan->user_id !== $user->id) {
            abort(403, 'Anda hanya dapat mengembalikan peminjaman milik Anda sendiri.');
        }

        if ($loan->status !== 'borrowed') {
            return back()->with('error', 'Aset ini tidak sedang dipinjam.');
        }

        $data = $request->validate([
            'return_condition' => ['required', Rule::in(array_keys(Asset::CONDITIONS))],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($loan, $data) {
            $loan->update([
                'status' => 'returned',
                'returned_at' => now(),
                'return_condition' => $data['return_condition'],
                'notes' => $data['notes'] ?? $loan->notes,
            ]);

            // Kondisi aset diperbarui jika dikembalikan dalam keadaan rusak.
            if ($data['return_condition'] !== 'baik') {
                $loan->asset->update(['asset_condition' => $data['return_condition']]);
            }

            ActivityLog::record('return', "Pengembalian {$loan->asset->name} oleh {$loan->borrower->name}");
        });

        return back()->with('success', 'Aset berhasil dikembalikan.');
    }
}
