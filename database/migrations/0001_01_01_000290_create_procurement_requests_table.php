<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('procurement_requests', function (Blueprint $table) {
            $table->id();
            $table->string('request_number')->unique();
            $table->foreignId('requester_id')->constrained('employees')->cascadeOnDelete();
            $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
            $table->text('purpose');
            $table->decimal('total_estimate', 15, 2)->default(0);

            // Status disinkronkan dari 'requests' terkait lewat Approval Engine
            // (lihat ApprovalService), plus status lanjutan setelah disetujui:
            // Staff -> Atasan -> Director -> Finance -> [approved] -> Pembelian -> Selesai.
            $table->enum('status', [
                'draft', 'submitted', 'in_review', 'approved', 'rejected', 'returned',
                'purchasing', 'completed',
            ])->default('draft');

            // Referensi ke 'requests' (Approval Engine terpusat, sama pola dengan leave_requests).
            $table->foreignId('request_id')->nullable()->constrained('requests')->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('procurement_requests');
    }
};
