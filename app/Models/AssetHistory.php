<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssetHistory extends Model
{
    // Riwayat hanya ditambah, tidak pernah diubah: tidak ada kolom updated_at
    public const UPDATED_AT = null;

    protected $fillable = [
        'asset_id',
        'user_id',
        'event_type',
        'old_value',
        'new_value',
        'description',
    ];

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class)->withTrashed();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
