<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()
                ->constrained('document_categories')->nullOnDelete();
            $table->string('title');
            $table->string('document_number')->unique();
            $table->text('description')->nullable();
            $table->string('file_path')->nullable();
            $table->unsignedInteger('version')->default(1);
            $table->enum('access_level', ['public', 'internal', 'confidential'])->default('internal');
            // owner_id merujuk ke employees.id (karyawan pemilik/penanggung jawab dokumen).
            $table->foreignId('owner_id')->nullable()
                ->constrained('employees')->nullOnDelete();
            $table->enum('status', ['draft', 'active', 'archived'])->default('draft');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
