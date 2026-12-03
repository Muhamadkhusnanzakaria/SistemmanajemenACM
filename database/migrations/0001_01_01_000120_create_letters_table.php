<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('letters', function (Blueprint $table) {
            $table->id();

            // Nomor surat resmi — hanya terisi untuk surat KELUAR, dan baru
            // dibuat otomatis saat statusnya disetujui Director ("approved").
            // Formatnya mengikuti sistem yang sudah dipakai perusahaan:
            // {urut}/{jenis}/{divisi}/ACM/{bulan_romawi}/{tahun}
            $table->string('letter_number')->nullable()->unique();

            $table->enum('type', ['incoming', 'outgoing']); // Surat Masuk / Surat Keluar

            // Dua kolom berikut dipakai KHUSUS untuk surat keluar, supaya nomor
            // surat bisa dibentuk otomatis — mengikuti kode yang sudah ada di
            // sistem penomoran surat perusahaan (lihat Referensi Phase 1).
            $table->string('jenis_kode', 10)->nullable();    // SP, SPK, ST, SK, SKET, SU, SPB, ND, UM
            $table->string('division_code', 10)->nullable(); // DIR, OPS, KRP, SEK

            $table->string('subject');
            $table->string('sender')->nullable();    // wajib diisi kalau surat masuk
            $table->string('recipient')->nullable(); // wajib diisi kalau surat keluar

            $table->date('letter_date');           // tanggal yang tertera di surat
            $table->date('received_date')->nullable(); // khusus surat masuk

            $table->text('description')->nullable();
            $table->string('file_path')->nullable(); // hasil scan / draft surat

            // Status menyatukan 2 alur dari blueprint:
            //   Surat Masuk : received -> dispositioned -> in_progress -> completed -> archived
            //   Surat Keluar: draft -> review -> approved -> sent -> archived
            $table->enum('status', [
                'draft', 'review', 'approved', 'sent',
                'received', 'dispositioned', 'in_progress', 'completed',
                'archived', 'rejected',
            ])->default('draft');

            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('letters');
    }
};
