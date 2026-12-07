<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Asset;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AssetController extends Controller
{
    public function index(Request $request): View
    {
        $assets = Asset::with('category')->withBorrowed()
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.$request->q.'%';
                $q->where(fn ($w) => $w->where('name', 'like', $term)
                    ->orWhere('code', 'like', $term)
                    ->orWhere('location', 'like', $term));
            })
            ->when($request->filled('category'), fn ($q) => $q->where('category_id', $request->category))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('condition'), fn ($q) => $q->where('asset_condition', $request->condition))
            ->when($request->filled('location'), fn ($q) => $q->where('location', 'like', '%'.$request->location.'%'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('assets.index', [
            'assets' => $assets,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        $nextId = (Asset::max('id') ?? 0) + 1;

        return view('assets.create', [
            'categories' => Category::orderBy('name')->get(),
            'suggestedCode' => 'AST-'.str_pad((string) $nextId, 4, '0', STR_PAD_LEFT),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $asset = Asset::create($this->validated($request));
        ActivityLog::record('asset', "Menambahkan aset {$asset->code} - {$asset->name}");

        return redirect()->route('assets.show', $asset)->with('success', 'Aset berhasil ditambahkan.');
    }

    public function show(Asset $asset): View
    {
        $asset->load('category')->loadSum(['loans as borrowed_qty' => fn ($q) => $q->where('status', 'borrowed')], 'quantity');

        return view('assets.show', [
            'asset' => $asset,
            'loans' => $asset->loans()->with('borrower')->latest()->take(10)->get(),
            'maintenance' => $asset->maintenanceRecords()->latest('start_date')->take(10)->get(),
        ]);
    }

    public function edit(Asset $asset): View
    {
        return view('assets.edit', [
            'asset' => $asset,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Asset $asset): RedirectResponse
    {
        $asset->update($this->validated($request, $asset));
        ActivityLog::record('asset', "Memperbarui aset {$asset->code} - {$asset->name}");

        return redirect()->route('assets.show', $asset)->with('success', 'Aset berhasil diperbarui.');
    }

    public function destroy(Asset $asset): RedirectResponse
    {
        if ($asset->loans()->whereIn('status', ['pending', 'borrowed'])->exists()) {
            return back()->with('error', 'Aset tidak dapat dihapus karena masih memiliki peminjaman aktif.');
        }

        $label = "{$asset->code} - {$asset->name}";
        $asset->delete();
        ActivityLog::record('asset', "Menghapus aset {$label}");

        return redirect()->route('assets.index')->with('success', 'Aset berhasil dihapus.');
    }

    private function validated(Request $request, ?Asset $asset = null): array
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:30', Rule::unique('assets', 'code')->ignore($asset?->id)],
            'name' => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'exists:categories,id'],
            'description' => ['nullable', 'string', 'max:2000'],
            'quantity' => ['required', 'integer', 'min:1', 'max:100000'],
            'location' => ['required', 'string', 'max:150'],
            'asset_condition' => ['required', Rule::in(array_keys(Asset::CONDITIONS))],
            'purchase_date' => ['nullable', 'date'],
            'purchase_price' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', Rule::in(array_keys(Asset::STATUSES))],
        ]);

        $data['purchase_price'] ??= 0;

        return $data;
    }
}
