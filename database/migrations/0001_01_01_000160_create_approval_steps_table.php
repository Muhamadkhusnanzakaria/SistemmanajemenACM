<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('approval_steps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('request_id')->constrained('requests')->cascadeOnDelete();
            $table->unsignedTinyInteger('step_order'); // urutan approval: 1, 2, 3, ...
            $table->foreignId('approver_id')->constrained('users')->cascadeOnDelete();

            $table->enum('status', ['pending', 'approved', 'rejected', 'returned', 'skipped'])
                ->default('pending');

            $table->text('note')->nullable();
            $table->timestamp('approved_at')->nullable();

            // Sesuai blueprint: tabel ini hanya punya created_at, tidak ada updated_at.
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('approval_steps');
    }
};
