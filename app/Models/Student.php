<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'nis',
        'nisn',
        'nama',
        'kelas',
        'jk',
        'ket',
        'kelas_pesantren'
    ];
    
    public function getKetLabelAttribute()
    {
        return config('penilaian.label')[$this->ket] ?? '-';
    }

    public function getKetBacaAttribute()
    {
        return config('penilaian.baca')[$this->ket] ?? '-';
    }

    public function getKetSikapAttribute()
    {
        return config('penilaian.sikap')[$this->ket] ?? '-';
    }
}
