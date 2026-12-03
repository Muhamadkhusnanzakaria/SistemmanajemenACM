<?php

namespace App\Services;

use App\Models\Letter;
use Carbon\Carbon;

/**
 * Menghasilkan nomor surat KELUAR mengikuti format yang sudah dipakai
 * perusahaan di sistem administrasi surat (Excel & portal sebelumnya):
 *
 *   {urut 3 digit}/{jenis}/{divisi}/ACM/{bulan romawi}/{tahun}
 *   contoh: 001/SPK/OPS/ACM/VIII/2026
 *
 * Nomor urut dihitung ulang dari 001 setiap tahun berjalan, dihitung dari
 * jumlah surat keluar yang SUDAH BERNOMOR (letter_number tidak null) pada
 * tahun yang sama dengan tanggal surat.
 */
class LetterNumberService
{
    private const ROMAN_MONTHS = [
        1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI',
        7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII',
    ];

    public function generate(Letter $letter): string
    {
        if (! $letter->letter_date) {
            throw new \InvalidArgumentException('Surat harus memiliki tanggal surat sebelum nomor dibuat.');
        }
        if (! $letter->jenis_kode || ! $letter->division_code) {
            throw new \InvalidArgumentException('Jenis surat dan divisi wajib diisi sebelum nomor dibuat.');
        }

        $date = Carbon::parse($letter->letter_date);
        $year = $date->year;

        $count = Letter::where('type', 'outgoing')
            ->whereNotNull('letter_number')
            ->whereYear('letter_date', $year)
            ->where('id', '!=', $letter->id)
            ->count();

        $urut = str_pad((string) ($count + 1), 3, '0', STR_PAD_LEFT);
        $romawi = self::ROMAN_MONTHS[$date->month];

        return "{$urut}/{$letter->jenis_kode}/{$letter->division_code}/ACM/{$romawi}/{$year}";
    }
}
