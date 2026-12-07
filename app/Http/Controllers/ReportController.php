<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function inventory(Request $request): View
    {
        $assets = $this->query($request);

        return view('reports.inventory', [
            'assets' => $assets,
            'categories' => Category::orderBy('name')->get(),
            'totalUnits' => $assets->sum('quantity'),
            'totalValue' => $assets->sum(fn ($a) => $a->quantity * (float) $a->purchase_price),
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $assets = $this->query($request);

        return response()->streamDownload(function () use ($assets) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM agar terbaca benar di Excel
            fputcsv($out, ['Kode', 'Nama', 'Kategori', 'Jumlah', 'Lokasi', 'Kondisi', 'Status', 'Tgl Pembelian', 'Harga Satuan', 'Total Nilai']);
            foreach ($assets as $a) {
                fputcsv($out, [
                    $a->code, $a->name, $a->category->name, $a->quantity, $a->location,
                    $a->condition_label, $a->status_label, optional($a->purchase_date)->format('Y-m-d'),
                    $a->purchase_price, $a->quantity * (float) $a->purchase_price,
                ]);
            }
            fclose($out);
        }, 'laporan-inventaris-atelier-'.now()->format('Ymd-His').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function query(Request $request): Collection
    {
        return Asset::with('category')
            ->when($request->filled('category'), fn ($q) => $q->where('category_id', $request->category))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('condition'), fn ($q) => $q->where('asset_condition', $request->condition))
            ->orderBy('code')
            ->get();
    }
}
