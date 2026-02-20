<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesantren Ekologi 2026</title>
    @vite('resources/css/app.css')
</head>

<body class="min-h-screen flex items-center justify-center px-4 bg-linear-to-br from-green-50 to-green-100 relative overflow-hidden">

    <div class="fixed bottom-0 left-0
            w-full h-[50vh] md:h-full md:bg-bottom-left bg-no-repeat bg-contain bg-bottom opacity-10 pointer-events-none z-0"
     style="background-image: url('{{ asset('images/bg.svg') }}');">
    </div>

    <!-- Card -->
    <div class="relative z-10 w-full max-w-md bg-white 
                rounded-2xl shadow-lg border border-green-100 p-8">

        <!-- Logo -->
        <div class="flex justify-center mb-6">
            <img src="https://smkn2sumedang.sch.id/icons/logo-smea.svg"
                 alt="Logo SMKN 2 Sumedang"
                 class="w-24 h-auto">
        </div>

        <!-- Header -->
        <div class="text-center mb-8 space-y-1">
            <h1 class="text-sm font-semibold tracking-wider text-green-700">
                PESANTREN EKOLOGI
            </h1>

            <h2 class="text-lg font-bold text-gray-900">
                SMKN 2 SUMEDANG
            </h2>

            <p class="text-sm text-gray-500">
                Tahun 2026
            </p>
        </div>

        <!-- Form -->
        <form method="POST" action="{{ route('search') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm text-gray-600 mb-2">
                    NIS / NISN
                </label>

                <input type="text"
                    name="nis"
                    required
                    inputmode="numeric"
                    pattern="[0-9]*"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm
                           focus:ring-2 focus:ring-green-600 focus:border-green-600
                           focus:outline-none transition"
                    placeholder="Masukkan NIS atau NISN">
            </div>

            <button type="submit"
                class="w-full bg-green-600 text-white py-3 rounded-xl text-sm font-medium
                       hover:bg-green-700 active:scale-[0.98] transition-all duration-150">
                Cek Hasil
            </button>
        </form>

        <!-- Footer -->
        <div class="text-center mt-8 text-xs text-gray-400">
            © {{ date('Y') }} SMKN 2 Sumedang
        </div>

    </div>

</body>
</html>
