<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\StudentsImport;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Excel::import(new StudentsImport, storage_path('app/students.xlsx'));
    }
}
