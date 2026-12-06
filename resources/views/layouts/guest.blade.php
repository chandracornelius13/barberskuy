<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Barberskuy') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#09090b] font-['Inter'] text-zinc-300 antialiased">
    <div class="grid min-h-screen lg:grid-cols-2">

        {{-- KIRI: foto + teks di bagian bawah (hanya layar besar) --}}
        <aside class="relative hidden lg:block">
            <img src="{{ asset('images/login.jpg') }}" alt="" class="absolute inset-0 h-full w-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-[#09090b] via-[#09090b]/50 to-transparent"></div>

            <div class="relative flex h-full flex-col justify-end p-11">
                <a href="{{ url('/') }}" class="flex items-center gap-2.5">
                    <img src="{{ asset('images/logo.png') }}" alt="Barberskuy" class="h-9 w-auto">
                    <span class="font-['Poppins'] text-[15px] font-semibold text-white">Barberskuy<span class="text-[#C9A55C]">.</span></span>
                </a>

                <h2 class="mt-5 max-w-[360px] font-['Poppins'] text-[32px] font-medium leading-[1.2] text-white">
                    Satu sistem untuk pelanggan, barber, dan pemilik cabang.
                </h2>
                <p class="mt-4 max-w-[330px] text-[12px] leading-relaxed text-zinc-400">
                    Kelola booking, layanan, pembayaran, dan laporan pendapatan dari satu dashboard.
                </p>
            </div>
        </aside>

        {{-- KANAN: form di tengah --}}
        <main class="flex items-center justify-center px-6 py-12">
            <div class="w-full max-w-[346px]">

                {{-- Logo kecil, hanya tampil di HP/tablet --}}
                <a href="{{ url('/') }}" class="mb-10 flex items-center gap-2.5 lg:hidden">
                    <img src="{{ asset('images/logo.png') }}" alt="Barberskuy" class="h-9 w-auto">
                    <span class="font-['Poppins'] text-[17px] font-semibold text-white">Barberskuy<span class="text-[#C9A55C]">.</span></span>
                </a>

                {{ $slot }}
            </div>
        </main>
    </div>
</body>
</html>