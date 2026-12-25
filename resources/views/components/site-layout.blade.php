@props(['title' => 'BarbersKuy'])
@php
    $links = [
        ['Dashboard', route('dashboard'), 'dashboard'],
        ['Booking', route('booking.create'), 'booking.create'],
        ['My Booking', route('booking.index'), 'booking.index'],
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} - BarbersKuy</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#09090b] text-zinc-200 antialiased">
    <header class="sticky top-0 z-40 border-b border-white/10 bg-[#09090b]/90 backdrop-blur">
        <nav class="mx-auto flex max-w-5xl flex-wrap items-center justify-between gap-3 px-4 py-3">
            <a href="{{ route('home') }}" class="flex items-center">
                <img src="{{ asset('images/logo.png') }}" alt="BarbersKuy" class="h-9 w-auto">
                <span class="ml-2 font-['Poppins'] font-bold text-white">Barberskuy<span class="text-[#C9A55C]">.</span></span>
            </a>

            <div class="flex items-center gap-4 text-sm sm:gap-6">
                @foreach ($links as [$label, $url, $routeName])
                    <a href="{{ $url }}"
                       class="{{ request()->routeIs($routeName) ? 'font-medium text-[#C9A55C]' : 'text-zinc-300 hover:text-[#C9A55C]' }}">
                        {{ $label }}
                    </a>
                @endforeach

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="text-zinc-500 hover:text-white">Keluar</button>
                </form>
            </div>
        </nav>
    </header>

    <main>{{ $slot }}</main>
</body>
</html>