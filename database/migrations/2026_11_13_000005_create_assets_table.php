<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            $table->string('asset_code', 20)->unique();
            $table->string('name', 150);
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->foreignId('division_id')->constrained()->restrictOnDelete();
            $table->foreignId('location_id')->constrained()->restrictOnDelete();
            $table->string('brand', 100)->nullable();
            $table->string('model', 100)->nullable();
            $table->string('serial_number', 100)->nullable()->unique();
            $table->date('purchase_date');
            $table->decimal('purchase_price', 15, 2)->default(0);
            $table->string('supplier', 150)->nullable();
            $table->date('warranty_until')->nullable();
            // Catatan: CONDITION adalah kata cadangan MySQL, jadi kolom diberi nama asset_condition
            $table->enum('asset_condition', ['good', 'fair', 'poor'])->default('good');
            $table->enum('status', ['active', 'in_storage', 'under_maintenance', 'disposed'])->default('active');
            $table->string('image_path')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->softDeletes();
            $table->timestamps();

            $table->index('name');
            $table->index('asset_condition');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};
