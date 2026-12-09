<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sesi Kedaluwarsa — SARTIKA</title>
    @vite(['resources/css/app.css'])
</head>
<body class="font-sans antialiased bg-[#FAF5F6] text-[#331F24] min-h-screen flex items-center justify-center p-6">
    <div class="max-w-md w-full bg-white rounded-3xl border border-[#E5CDD3] shadow-xl p-8 text-center">
        <div class="w-14 h-14 mx-auto rounded-2xl bg-[#F2E3E7] text-[#CB4D6D] flex items-center justify-center mb-4">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <span class="inline-block px-3 py-1 rounded-full bg-[#F2E3E7] text-[#CB4D6D] text-xs font-bold mb-3">Kode 419 • Sesi Kedaluwarsa</span>
        <h1 class="text-xl font-bold text-[#331F24]">Halaman Perlu Diperbarui</h1>
        <p class="text-sm text-[#75565E] mt-2 leading-relaxed">
            Token keamanan halaman telah kedaluwarsa karena halaman terbuka terlalu lama. Silakan kembali atau muat ulang halaman untuk melanjutkan.
        </p>
        <div class="mt-6 flex flex-col sm:flex-row gap-2.5 justify-center">
            <button type="button" onclick="window.history.back()"
                    class="px-4 py-2.5 rounded-xl bg-[#F2E3E7] hover:bg-[#E5CDD3] text-[#331F24] text-sm font-semibold transition">
                Kembali ke Form
            </button>
            <a href="{{ route('login') }}"
               class="px-4 py-2.5 rounded-xl bg-[#CB4D6D] hover:bg-[#B03C5A] text-white text-sm font-semibold transition">
                Masuk Kembali
            </a>
        </div>
    </div>
</body>
</html>
