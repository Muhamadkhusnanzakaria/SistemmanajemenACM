<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leave_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->string('leave_type'); // Cuti Tahunan, Cuti Sakit, Izin, dst.
            $table->date('start_date');
            $table->date('end_date');
            $table->text('reason')->nullable();

            // Status di sini mengikuti status 'requests' terkait (disinkronkan
            // otomatis oleh ApprovalService setiap ada keputusan approval).
            $table->enum('status', [
                'draft', 'submitted', 'in_review', 'approved', 'rejected', 'returned', 'completed',
            ])->default('draft');

            $table->foreignId('request_id')->nullable()->constrained('requests')->nullOnDelete();

            // Sesuai blueprint: tabel ini hanya punya created_at, tidak ada updated_at.
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leave_requests');
    }
};
