<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asset_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained('assets')->cascadeOnDelete();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->date('assigned_date');
            $table->date('returned_date')->nullable();
            $table->enum('condition_before', ['baru', 'baik', 'rusak_ringan', 'rusak_berat'])->nullable();
            $table->enum('condition_after', ['baru', 'baik', 'rusak_ringan', 'rusak_berat'])->nullable();
            $table->text('notes')->nullable();

            // Sesuai blueprint: tabel ini hanya punya created_at, tidak ada updated_at.
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asset_assignments');
    }
};
