<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Asset extends Model
{
    public const CONDITIONS = [
        'baik' => 'Baik',
        'rusak_ringan' => 'Rusak Ringan',
        'rusak_berat' => 'Rusak Berat',
    ];

    public const STATUSES = [
        'available' => 'Tersedia',
        'maintenance' => 'Perawatan',
        'inactive' => 'Nonaktif',
    ];

    protected $fillable = [
        'code', 'name', 'category_id', 'description', 'quantity', 'location',
        'asset_condition', 'purchase_date', 'purchase_price', 'status',
    ];

    protected function casts(): array
    {
        return [
            'purchase_date' => 'date',
            'purchase_price' => 'decimal:2',
            'quantity' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function loans(): HasMany
    {
        return $this->hasMany(AssetLoan::class);
    }

    public function maintenanceRecords(): HasMany
    {
        return $this->hasMany(MaintenanceRecord::class);
    }

    /** Tambahkan jumlah unit yang sedang dipinjam sebagai kolom borrowed_qty. */
    public function scopeWithBorrowed(Builder $query): Builder
    {
        return $query->withSum(['loans as borrowed_qty' => fn ($q) => $q->where('status', 'borrowed')], 'quantity');
    }

    /** Jumlah unit yang masih bisa dipinjam. */
    public function getAvailableQuantityAttribute(): int
    {
        if (array_key_exists('borrowed_qty', $this->attributes)) {
            $borrowed = (int) $this->attributes['borrowed_qty'];
        } else {
            $borrowed = (int) $this->loans()->where('status', 'borrowed')->sum('quantity');
        }

        if ($this->status !== 'available') {
            return 0;
        }

        return max(0, $this->quantity - $borrowed);
    }

    public function getConditionLabelAttribute(): string
    {
        return self::CONDITIONS[$this->asset_condition] ?? $this->asset_condition;
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }
}
