<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Seleksi</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-linear-to-br from-green-50 to-green-100 min-h-screen px-4 py-6">

@if(!$student)

<div class="max-w-md mx-auto bg-white rounded-2xl shadow p-6 text-center">
    <h2 class="text-lg font-semibold text-red-600">
        Data Tidak Ditemukan
    </h2>

    <a href="/" class="mt-4 inline-block text-green-600 font-medium">
        Kembali
    </a>
</div>

@else

<div class="max-w-md mx-auto bg-white rounded-2xl shadow-lg p-6">
    <div class="flex justify-center mb-4">
        <img src="https://smkn2sumedang.sch.id/icons/logo-smea.svg" 
             alt="Logo SMKN 2 Sumedang" 
             class="w-24 h-auto">
    </div>
    <div class="text-center mb-5">
        <h2 class="text-lg font-bold text-gray-800">
            Hasil Seleksi BTQ
        </h2>
        <p class="text-sm text-gray-500">
            Pesantren Ekologi SMKN 2 Sumedang
        </p>
    </div>

    <div class="space-y-3 text-sm">
        <div class="flex justify-between">
            <span class="text-gray-500">NISN / NIS</span>
            <span class="font-medium text-right">
                {{ $student->nisn }} / {{ $student->nis }}
            </span>
        </div>

        <div class="flex justify-between">
            <span class="text-gray-500">Nama</span>
            <span class="font-medium text-right">{{ $student->nama }}</span>
        </div>

        <!-- <div class="flex justify-between">
            <span class="text-gray-500">Kelas</span>
            <span class="font-medium">{{ $student->kelas }}</span>
        </div> -->

        

        <div class="flex justify-between">
            <span class="text-gray-500">Jenis Kelamin</span>
            <span class="font-medium text-right">
                {{ $student->jk == 'L' ? 'Laki-Laki' : 'Perempuan' }}
            </span>
        </div>

        <div class="border-t pt-3 mt-3">

            <div class="text-center mb-3">
                <p class="text-gray-500 text-xs">Kelas Pesantren</p>
                <span class="text-3xl font-bold text-green-600">
                    {{ $student->kelas_pesantren }}
                </span>
            </div>

        </div>

    </div>

    <a href="{{ route('download', $student->id) }}"
        class="mt-6 block w-full bg-green-600 text-white py-3 rounded-xl text-center font-semibold active:scale-95 transition">
        Download Surat Keterangan
    </a>

</div>

@endif

</body>
</html>
