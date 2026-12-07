<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenance_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained('assets')->cascadeOnDelete();
            $table->enum('type', ['preventif', 'korektif'])->default('preventif');
            $table->text('description');
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->decimal('cost', 15, 2)->default(0);
            $table->string('technician')->nullable();
            $table->enum('status', ['in_progress', 'completed'])->default('in_progress');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenance_records');
    }
};
