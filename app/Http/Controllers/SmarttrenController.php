<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use Barryvdh\DomPDF\Facade\Pdf;

class SmarttrenController extends Controller
{
    public function index()
    {
        return view('smarttren.index');
    }

    public function search(Request $request)
    {
        $student = Student::where('nis', $request->nis)
            ->orWhere('nisn', $request->nis)
            ->first();

        return view('smarttren.result', compact('student'));
    }

    public function download($id)
    {
        $student = Student::findOrFail($id);

        $pdf = Pdf::loadView('smarttren.pdf', compact('student'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('Surat_Keterangan_BTQ_'.$student->nis.'.pdf');
    }
}
