<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('requests', function (Blueprint $table) {
            $table->id();
            $table->string('request_number')->unique();
            $table->string('request_type'); // 'leave', dan jenis lain menyusul (procurement, expense, dst.)
            $table->string('title');
            $table->text('description')->nullable();
            $table->foreignId('requester_id')->constrained('employees')->cascadeOnDelete();

            $table->enum('status', [
                'draft', 'submitted', 'in_review', 'approved', 'rejected', 'returned', 'completed',
            ])->default('draft');

            $table->enum('priority', ['low', 'normal', 'high'])->default('normal');

            // Referensi generik ke data detail pengajuan (mis. leave_requests.id).
            // Sengaja pakai kolom biasa (bukan morphTo) supaya persis mengikuti
            // definisi tabel di blueprint.
            $table->string('reference_type')->nullable();
            $table->unsignedBigInteger('reference_id')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('requests');
    }
};
