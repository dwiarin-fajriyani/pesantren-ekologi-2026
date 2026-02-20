<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nis' => '2025001',
                'nisn' => '005001001',
                'nama' => 'Ahmad Fauzan',
                'kelas_asli' => 'XI PPLG 1',
                'kompetensi_keahlian' => 'PPLG',
                'makhroj' => 90,
                'sifatul_huruf' => 88,
                'ahkamul_waqf' => 92,
                'sikap' => 95,
            ],
            [
                'nis' => '2025002',
                'nisn' => '005001002',
                'nama' => 'Siti Aisyah',
                'kelas_asli' => 'XI PPLG 2',
                'kompetensi_keahlian' => 'PPLG',
                'makhroj' => 78,
                'sifatul_huruf' => 80,
                'ahkamul_waqf' => 76,
                'sikap' => 82,
            ],
            [
                'nis' => '2025003',
                'nisn' => '005001003',
                'nama' => 'Muhammad Rizki',
                'kelas_asli' => 'XI TJKT 1',
                'kompetensi_keahlian' => 'TJKT',
                'makhroj' => 65,
                'sifatul_huruf' => 60,
                'ahkamul_waqf' => 70,
                'sikap' => 68,
            ],
            [
                'nis' => '2025004',
                'nisn' => '005001004',
                'nama' => 'Nabila Putri',
                'kelas_asli' => 'XI AKL 1',
                'kompetensi_keahlian' => 'AKL',
                'makhroj' => 55,
                'sifatul_huruf' => 58,
                'ahkamul_waqf' => 50,
                'sikap' => 60,
            ],
        ];

        foreach ($data as $item) {

            $rata = collect([
                $item['makhroj'],
                $item['sifatul_huruf'],
                $item['ahkamul_waqf'],
                $item['sikap']
            ])->avg();

            if ($rata >= 85) {
                $kelas = 'A';
                $hasil = 'Lulus';
            } elseif ($rata >= 75) {
                $kelas = 'B';
                $hasil = 'Lulus';
            } elseif ($rata >= 60) {
                $kelas = 'C';
                $hasil = 'Perlu Pembinaan';
            } else {
                $kelas = 'D';
                $hasil = 'Perlu Pembinaan';
            }

            Student::create([
                ...$item,
                'kelas_smarttren' => $kelas,
                'hasil_seleksi' => $hasil
            ]);
        }
    }
}
