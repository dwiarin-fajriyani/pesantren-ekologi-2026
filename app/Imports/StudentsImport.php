<?php

namespace App\Imports;

use App\Models\Student;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class StudentsImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        return new Student([
            'nis' => $row['nis'],
            'nisn' => $row['nisn'],
            'nama' => $row['nama'],
            'kelas' => null, // dikosongkan sesuai permintaan
            'jk' => $row['jk'],
            'ket' => $row['ket'],
            'kelas_pesantren' => $row['kelas_pesantren'],
        ]);
    }
}
