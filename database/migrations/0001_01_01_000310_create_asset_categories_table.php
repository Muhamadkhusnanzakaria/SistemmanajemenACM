<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Blueprint menyebut assets.category_id FK tanpa mendefinisikan tabel
     * kategorinya secara eksplisit. Tabel ini ditambahkan sebagai ekstensi
     * wajar, mengikuti pola expense_categories/document_categories yang
     * sudah ada di phase sebelumnya.
     */
    public function up(): void
    {
        Schema::create('asset_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asset_categories');
    }
};
