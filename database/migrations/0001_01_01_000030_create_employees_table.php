<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('employee_number')->unique();
            $table->string('full_name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            $table->date('birth_date')->nullable();
            $table->date('join_date')->nullable();

            $table->foreignId('department_id')->nullable()
                ->constrained('departments')->nullOnDelete();
            $table->foreignId('position_id')->nullable()
                ->constrained('positions')->nullOnDelete();

            // Atasan langsung — self-reference ke tabel yang sama.
            $table->foreignId('supervisor_id')->nullable()
                ->constrained('employees')->nullOnDelete();

            $table->enum('employment_status', ['active', 'resigned', 'terminated', 'on_leave'])
                ->default('active');
            $table->string('photo')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
