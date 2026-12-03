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
            $table->string('asset_code')->unique();
            $table->string('name');
            $table->foreignId('category_id')->nullable()->constrained('asset_categories')->nullOnDelete();
            $table->date('purchase_date')->nullable();
            $table->decimal('purchase_price', 15, 2)->nullable();
            $table->enum('condition', ['baru', 'baik', 'rusak_ringan', 'rusak_berat'])->default('baru');
            $table->string('location')->nullable();

            // 'in_use' otomatis lewat asset_assignments (lihat AssetController),
            // bukan dipilih manual, supaya statusnya selalu akurat.
            $table->enum('status', ['available', 'in_use', 'maintenance', 'disposed'])->default('available');

            $table->string('serial_number')->nullable();

            // Sesuai blueprint: tabel ini hanya punya created_at, tidak ada updated_at.
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};
