<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asset_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained()->restrictOnDelete();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->enum('event_type', [
                'registered',
                'updated',
                'location_changed',
                'condition_changed',
                'status_changed',
                'maintenance',
                'disposed',
            ]);
            $table->string('old_value')->nullable();
            $table->string('new_value')->nullable();
            $table->string('description');
            // Hanya created_at: riwayat tidak pernah diubah
            $table->timestamp('created_at')->useCurrent();

            $table->index(['asset_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asset_histories');
    }
};
