<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Asset;
use App\Models\AssetLoan;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $assets = Asset::withBorrowed()->with('category')->get();

        $stats = [
            'total_types' => $assets->count(),
            'total_units' => $assets->sum('quantity'),
            'available' => $assets->where('status', 'available')->sum(fn ($a) => $a->available_quantity),
            'borrowed' => $assets->sum(fn ($a) => (int) $a->borrowed_qty),
            'maintenance' => $assets->where('status', 'maintenance')->count(),
            'pending_loans' => AssetLoan::where('status', 'pending')->count(),
            'overdue' => AssetLoan::where('status', 'borrowed')->whereDate('due_date', '<', now())->count(),
        ];

        // Grafik 1: unit per kategori
        $byCategory = $assets->groupBy(fn ($a) => $a->category->name)
            ->map(fn ($g) => $g->sum('quantity'));

        // Grafik 2: kondisi aset
        $byCondition = [];
        foreach (Asset::CONDITIONS as $key => $label) {
            $byCondition[$label] = $assets->where('asset_condition', $key)->count();
        }

        // Grafik 3: peminjaman 6 bulan terakhir
        $months = collect(range(5, 0))->map(fn ($i) => now()->startOfMonth()->subMonths($i));
        $loanRows = AssetLoan::where('loan_date', '>=', $months->first())->get()
            ->groupBy(fn ($l) => $l->loan_date->format('Y-m'));
        $loanTrend = $months->mapWithKeys(fn ($m) => [
            $m->translatedFormat('M Y') => $loanRows->get($m->format('Y-m'), collect())->count(),
        ]);

        return view('dashboard', [
            'stats' => $stats,
            'byCategory' => $byCategory,
            'byCondition' => $byCondition,
            'loanTrend' => $loanTrend,
            'recentAssets' => Asset::with('category')->latest()->take(5)->get(),
            'activities' => ActivityLog::with('user')->latest()->take(8)->get(),
            'loanSummary' => AssetLoan::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
        ]);
    }
}
