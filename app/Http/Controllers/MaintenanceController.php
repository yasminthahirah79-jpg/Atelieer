<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Asset;
use App\Models\MaintenanceRecord;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MaintenanceController extends Controller
{
    public function index(Request $request): View
    {
        $records = MaintenanceRecord::with(['asset', 'creator'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->latest('start_date')
            ->paginate(10)
            ->withQueryString();

        return view('maintenance.index', compact('records'));
    }

    public function create(): View
    {
        return view('maintenance.create', [
            'assets' => Asset::where('status', 'available')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'asset_id' => ['required', 'exists:assets,id'],
            'type' => ['required', Rule::in(['preventif', 'korektif'])],
            'description' => ['required', 'string', 'max:2000'],
            'start_date' => ['required', 'date'],
            'cost' => ['nullable', 'numeric', 'min:0'],
            'technician' => ['nullable', 'string', 'max:150'],
        ]);
        $data['cost'] ??= 0;

        $asset = Asset::findOrFail($data['asset_id']);

        if ($asset->loans()->where('status', 'borrowed')->exists()) {
            return back()->withInput()->withErrors(['asset_id' => 'Aset sedang dipinjam dan belum dapat dirawat.']);
        }

        DB::transaction(function () use ($data, $asset) {
            MaintenanceRecord::create($data + ['status' => 'in_progress', 'created_by' => auth()->id()]);
            $asset->update(['status' => 'maintenance']);
            ActivityLog::record('maintenance', "Memulai pemeliharaan {$asset->name}");
        });

        return redirect()->route('maintenance.index')->with('success', 'Pemeliharaan dicatat dan status aset diubah menjadi Perawatan.');
    }

    public function complete(Request $request, MaintenanceRecord $record): RedirectResponse
    {
        if ($record->status === 'completed') {
            return back()->with('error', 'Pemeliharaan ini sudah selesai.');
        }

        $data = $request->validate([
            'end_date' => ['required', 'date', 'after_or_equal:'.$record->start_date->format('Y-m-d')],
            'cost' => ['nullable', 'numeric', 'min:0'],
            'asset_condition' => ['required', Rule::in(array_keys(Asset::CONDITIONS))],
        ]);

        DB::transaction(function () use ($record, $data) {
            $record->update([
                'status' => 'completed',
                'end_date' => $data['end_date'],
                'cost' => $data['cost'] ?? $record->cost,
            ]);
            $record->asset->update(['status' => 'available', 'asset_condition' => $data['asset_condition']]);
            ActivityLog::record('maintenance', "Menyelesaikan pemeliharaan {$record->asset->name}");
        });

        return back()->with('success', 'Pemeliharaan selesai. Aset kembali tersedia.');
    }
}
