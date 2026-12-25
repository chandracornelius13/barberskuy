<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Barberskuy — Premium Barbershop</title>
    <meta name="description" content="Barberskuy menghubungkan pelanggan dengan barber terbaik. Pilih layanan, barber, dan jam kedatangan.">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

@php
    // Data ($services, $barbers, $branches, $testimonials, $stats) datang dari HomeController.
    $star = fn ($class = 'h-3.5 w-3.5') => '<svg class="'.$class.' fill-[#C9A55C]" viewBox="0 0 20 20" aria-hidden="true"><path d="M10 1.5l2.6 5.5 6 .8-4.4 4.2 1.1 6L10 15.1 4.7 18l1.1-6L1.4 7.8l6-.8L10 1.5z"/></svg>';

    $container = 'mx-auto w-full max-w-[1128px] px-6';
    $label = "font-['Inter'] text-[11px] font-medium uppercase tracking-[0.22em] text-[#C9A55C]";
    $h2 = "font-['Poppins'] text-3xl font-semibold leading-[1.15] tracking-tight text-white sm:text-4xl";
@endphp

<body class="bg-[#09090b] font-['Inter'] text-zinc-300 antialiased">

    {{-- ================= NAVBAR ================= --}}
    <header x-data="{ open: false }" class="sticky top-0 z-50 border-b border-white/5 bg-[#09090b]/80 backdrop-blur-md">
        <div class="{{ $container }} flex h-[72px] items-center justify-between">
            <a href="#home" class="flex items-center gap-2.5">
                <img src="{{ asset('images/logo.png') }}" alt="Barberskuy" class="h-9 w-auto">
                <span class="font-['Poppins'] text-[17px] font-semibold text-white">Barberskuy<span class="text-[#C9A55C]">.</span></span>
            </a>

            <nav class="hidden items-center gap-9 text-[13px] text-zinc-400 md:flex">
                <a href="#home" class="transition hover:text-white">Home</a>
                <a href="#layanan" class="transition hover:text-white">Layanan</a>
                <a href="#barber" class="transition hover:text-white">Barber</a>
                <a href="#tentang" class="transition hover:text-white">Tentang</a>
            </nav>

            <div class="hidden items-center gap-6 md:flex">
                <!-- <a href="{{ route('login') }}" class="text-[13px] text-zinc-400 transition hover:text-white">Login</a> -->
                @auth
                    <a href="{{ auth()->user()->isStaff() ? url('/admin') : route('dashboard') }}" class="text-[13px] text-zinc-400 transition hover:text-white">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="text-[13px] text-zinc-400 transition hover:text-white">Login</a>
                @endauth
                <a href="{{ route('booking.create') }}" class="rounded-full bg-[#C9A55C] px-5 py-2.5 text-[13px] font-medium text-black transition hover:bg-[#d8b873]">Booking Sekarang</a>
            </div>

            <button @click="open = !open" class="flex h-10 w-10 items-center justify-center rounded-lg border border-white/10 text-zinc-300 md:hidden" aria-label="Menu">
                <svg x-show="!open" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
                <svg x-show="open" x-cloak class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
        </div>

        <div x-show="open" x-cloak x-transition class="border-t border-white/5 md:hidden">
            <div class="{{ $container }} flex flex-col gap-1 py-4 text-sm">
                <a @click="open = false" href="#home" class="rounded-lg px-3 py-2.5 text-zinc-300 hover:bg-white/5">Home</a>
                <a @click="open = false" href="#layanan" class="rounded-lg px-3 py-2.5 text-zinc-300 hover:bg-white/5">Layanan</a>
                <a @click="open = false" href="#barber" class="rounded-lg px-3 py-2.5 text-zinc-300 hover:bg-white/5">Barber</a>
                <a @click="open = false" href="#tentang" class="rounded-lg px-3 py-2.5 text-zinc-300 hover:bg-white/5">Tentang</a>
                <div class="mt-3 flex items-center gap-3">
                    <!-- <a href="{{ route('login') }}" class="flex-1 rounded-full border border-white/10 py-2.5 text-center text-zinc-200">Login</a> -->
                    @auth
                        <a href="{{ auth()->user()->isStaff() ? url('/admin') : route('dashboard') }}" class="flex-1 rounded-full border border-white/10 py-2.5 text-center text-zinc-200">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="flex-1 rounded-full border border-white/10 py-2.5 text-center text-zinc-200">Login</a>
                    @endauth
                    <a href="{{ route('booking.create') }}" class="flex-1 rounded-full bg-[#C9A55C] py-2.5 text-center font-medium text-black">Booking Sekarang</a>
                </div>
            </div>
        </div>
    </header>

    <main>
        {{-- ================= HERO ================= --}}
        <section id="home" class="relative scroll-mt-20 overflow-hidden">
            <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_at_top_left,rgba(201,165,92,0.07),transparent_55%)]"></div>

            <div class="{{ $container }} relative grid items-center gap-14 py-14 sm:py-20 lg:grid-cols-2 lg:gap-12 lg:py-[72px]">
                <div>
                    <h1 class="mt-7 font-['Poppins'] text-[44px] font-semibold leading-[1.06] tracking-tight text-white sm:text-6xl lg:text-[64px]">
                        Gaya rapi,<br><span class="text-[#C9A55C]">tanpa antre.</span>
                    </h1>

                    <p class="mt-6 max-w-[440px] text-[15px] leading-relaxed text-zinc-400">
                        Barberskuy menghubungkan pelanggan dengan barber terbaik di kota Anda. Pilih layanan, barber, dan jam kedatangan — sisanya kami yang urus.
                    </p>

                    <div class="mt-9 flex flex-wrap items-center gap-3">
                        <a href="{{ route('booking.create') }}" class="inline-flex items-center gap-2.5 rounded-full bg-[#C9A55C] px-6 py-3.5 text-[13px] font-medium text-black transition hover:bg-[#d8b873]">
                            Booking Sekarang
                            <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 12 12"><path stroke-linecap="round" stroke-linejoin="round" d="M3 9l6-6M4 3h5v5"/></svg>
                        </a>
                        <a href="#layanan" class="rounded-full border border-white/15 bg-[#09090b] px-6 py-3.5 text-[13px] font-medium text-white transition hover:border-white/30">Lihat Layanan</a>
                    </div>

                    <dl class="mt-12 flex flex-wrap gap-x-10 gap-y-6 border-t border-white/10 pt-8 lg:max-w-[525px]">
                        <div>
                            <dd class="text-2xl font-semibold text-white">{{ number_format($stats['branches'], 0, ',', '.') }}</dd>
                            <dt class="mt-1 text-[10px] uppercase tracking-[0.16em] text-zinc-500">Cabang aktif</dt>
                        </div>
                        <div>
                            <dd class="text-2xl font-semibold text-white">{{ number_format($stats['barbers'], 0, ',', '.') }}</dd>
                            <dt class="mt-1 text-[10px] uppercase tracking-[0.16em] text-zinc-500">Barber profesional</dt>
                        </div>
                        <div>
                            <dd class="text-2xl font-semibold text-white">{{ number_format($stats['served'], 0, ',', '.') }}</dd>
                            <dt class="mt-1 text-[10px] uppercase tracking-[0.16em] text-zinc-500">Pelanggan dilayani</dt>
                        </div>
                    </dl>
                </div>

                <div class="relative pb-5">
                    <div class="aspect-[4/5] overflow-hidden rounded-[28px] border border-white/10 bg-[#111113] sm:aspect-[4/3] lg:aspect-auto lg:h-[487px]">
                        <img src="{{ asset('images/hero.png') }}" alt="Barber sedang merapikan jenggot pelanggan" class="h-full w-full object-cover">
                    </div>

                    @if ($stats['review_count'] > 0)
                        <div class="absolute bottom-0 left-4 flex items-center gap-2.5 rounded-xl border border-white/10 bg-[#111113]/95 px-4 py-2.5 backdrop-blur sm:left-8">
                            <span class="flex gap-0.5">@for ($i = 0; $i < 5; $i++){!! $star('h-3 w-3') !!}@endfor</span>
                            <span class="text-[11px] text-zinc-400">
                                <b class="font-semibold text-white">{{ number_format($stats['rating'], 1) }}/5</b>
                                dari {{ number_format($stats['review_count'], 0, ',', '.') }} ulasan
                            </span>
                        </div>
                    @endif
                </div>
            </div>
        </section>

        {{-- ================= LAYANAN ================= --}}
        <section id="layanan" class="scroll-mt-16 border-t border-white/5 py-20 lg:py-24">
            <div class="{{ $container }}">
                <div class="grid items-end gap-6 md:grid-cols-2">
                    <div>
                        <p class="{{ $label }}">Layanan</p>
                        <h2 class="{{ $h2 }} mt-4 max-w-[420px]">Perawatan terbaik untuk setiap detail.</h2>
                    </div>
                    <p class="text-sm leading-relaxed text-zinc-400 md:ml-auto md:max-w-[330px]">
                        Semua layanan dikerjakan barber bersertifikat dengan produk premium. Harga transparan, tanpa biaya tambahan.
                    </p>
                </div>

                <div class="mt-12 grid gap-px overflow-hidden rounded-2xl border border-white/10 bg-white/10 sm:grid-cols-2 lg:grid-cols-3">
                    @forelse ($services as $service)
                        <div class="flex flex-col bg-[#111113] p-6 transition hover:bg-[#151518]">
                            <div class="flex items-center justify-between text-[11px] text-zinc-500">
                                <span class="font-mono">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                <span class="inline-flex items-center gap-1.5">
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 7v5l3 2"/></svg>
                                    {{ $service->duration_minutes }} menit
                                </span>
                            </div>
                            <h3 class="mt-7 font-['Poppins'] text-[17px] font-medium text-white">{{ $service->name }}</h3>
                            <p class="mb-6 mt-2.5 text-[13px] leading-relaxed text-zinc-400">{{ $service->description }}</p>
                            <div class="mt-auto flex items-center justify-between border-t border-white/10 pt-5">
                                <span class="text-[15px] font-medium text-[#C9A55C]">Rp{{ number_format($service->price, 0, ',', '.') }}</span>
                                <a href="{{ route('booking.create') }}" class="text-[12px] text-zinc-400 transition hover:text-white">Booking →</a>
                            </div>
                        </div>
                    @empty
                        <p class="col-span-full bg-[#111113] p-8 text-center text-sm text-zinc-500">Belum ada layanan.</p>
                    @endforelse
                </div>
            </div>
        </section>

        {{-- ================= TIM BARBER ================= --}}
        <section id="barber" class="scroll-mt-16 border-t border-white/5 py-20 lg:py-24">
            <div class="{{ $container }}">
                <div class="flex flex-col justify-between gap-6 md:flex-row md:items-end">
                    <div>
                        <p class="{{ $label }}">Tim Barber</p>
                        <h2 class="{{ $h2 }} mt-4">Tangan-tangan yang paham gaya Anda.</h2>
                    </div>
                    <div class="flex gap-8 text-[11px]">
                        @foreach ($branches as $branch)
                            <div>
                                <p class="font-['Poppins'] font-medium text-white">{{ $branch->name }}</p>
                                <p class="mt-1 text-zinc-500">{{ $branch->city }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="mt-12 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-5">
                    @forelse ($barbers as $barber)
                        <article>
                            <div class="relative aspect-[3/4] overflow-hidden rounded-2xl border border-white/10 bg-[#111113]">
                                <img src="{{ asset($barber->photo) }}" alt="{{ $barber->name }}" class="h-full w-full object-cover" loading="lazy">
                                <div class="absolute inset-x-0 bottom-0 h-20 bg-gradient-to-t from-black/80 to-transparent"></div>
                                <div class="absolute inset-x-3 bottom-3 flex items-center justify-between text-[10px]">
                                    <span class="inline-flex items-center gap-1 font-medium text-[#C9A55C]">{!! $star('h-3 w-3') !!} {{ number_format((float) $barber->rating, 1) }}</span>
                                    <span class="text-zinc-300">{{ substr($barber->start_time, 0, 5) }} - {{ substr($barber->end_time, 0, 5) }}</span>
                                </div>
                            </div>
                            <h3 class="mt-4 font-['Poppins'] text-[13px] font-medium text-white">{{ $barber->name }}</h3>
                            <p class="mt-1 text-[11px] text-zinc-400">{{ $barber->specialty }}</p>
                        </article>
                    @empty
                        <p class="col-span-full text-center text-sm text-zinc-500">Belum ada barber.</p>
                    @endforelse
                </div>
            </div>
        </section>

        {{-- ================= TENTANG ================= --}}
        <section id="tentang" class="scroll-mt-16 border-t border-white/5 py-20 lg:py-24">
            <div class="{{ $container }} grid items-center gap-12 lg:grid-cols-2 lg:gap-16">
                <div class="relative">
                    <div class="aspect-[4/3] overflow-hidden rounded-2xl border border-white/10 bg-[#111113] lg:h-[342px] lg:aspect-auto">
                        <img src="{{ asset('images/about.png') }}" alt="Interior Barberskuy" class="h-full w-full object-cover" loading="lazy">
                    </div>
                    <div class="absolute -top-3 right-3 rounded-xl border border-white/10 bg-[#111113] px-4 py-2.5 text-center sm:-right-4 sm:-top-4">
                        <p class="text-[9px] uppercase tracking-[0.2em] text-zinc-500">Sejak</p>
                        <p class="font-['Poppins'] text-lg font-semibold text-[#C9A55C]">2019</p>
                    </div>
                </div>

                <div>
                    <p class="{{ $label }}">Tentang Kami</p>
                    <h2 class="{{ $h2 }} mt-4">Bukan sekadar potong rambut.</h2>
                    <p class="mt-5 text-[14px] leading-[1.75] text-zinc-400">
                        Barberskuy lahir dari satu keyakinan sederhana: setiap pria berhak tampil percaya diri tanpa menghabiskan waktu berjam-jam menunggu. Kami menggabungkan teknik klasik dengan kenyamanan digital — semua jadwal, riwayat, dan pembayaran tercatat rapi.
                    </p>

                    <div class="mt-8 space-y-4">
                        @foreach ($branches as $branch)
                            <div class="rounded-xl border border-white/10 bg-[#111113] p-5">
                                <div class="flex items-center justify-between">
                                    <h3 class="font-['Poppins'] text-sm font-medium text-white">{{ $branch->name }}</h3>
                                    <span class="text-[10px] uppercase tracking-[0.18em] text-zinc-500">Buka</span>
                                </div>
                                <p class="mt-3 flex items-start gap-2.5 text-[12px] text-zinc-400">
                                    <svg class="mt-0.5 h-3.5 w-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21s7-5.6 7-11a7 7 0 10-14 0c0 5.4 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
                                    {{ $branch->address }}
                                </p>
                                <p class="mt-2 flex items-center gap-2.5 text-[12px] text-zinc-400">
                                    <svg class="h-3.5 w-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 4h4l2 5-2.5 1.5a11 11 0 005 5L15 13l5 2v4a2 2 0 01-2 2A16 16 0 013 6a2 2 0 012-2z"/></svg>
                                    {{ $branch->phone }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        {{-- ================= TESTIMONI ================= --}}
        <section class="border-t border-white/5 py-20 lg:py-24">
            <div class="{{ $container }}">
                <p class="{{ $label }}">Testimoni</p>
                <h2 class="{{ $h2 }} mt-4 max-w-[430px]">Kata mereka yang sudah duduk di kursi kami.</h2>

                <div class="mt-12 grid gap-5 md:grid-cols-3">
                    @forelse ($testimonials as $review)
                        @php
                            $customerName = $review->customer->name;
                            $avatar = 'images/avatars/'.str($customerName)->before(' ')->lower().'.jpg';
                            $branchShort = str_replace('Barberskuy ', '', $review->reservation->branch->name);
                        @endphp
                        <figure class="flex flex-col rounded-2xl border border-white/10 bg-[#111113] p-6">
                            <div class="flex gap-0.5">@for ($i = 0; $i < $review->rating; $i++){!! $star('h-3.5 w-3.5') !!}@endfor</div>
                            <blockquote class="mt-5 text-[13px] leading-relaxed text-zinc-200">“{{ $review->comment }}”</blockquote>
                            <figcaption class="mt-6 flex items-center gap-3 border-t border-white/10 pt-5">
                                @if (file_exists(public_path($avatar)))
                                    <img src="{{ asset($avatar) }}" alt="{{ $customerName }}" class="h-8 w-8 rounded-full bg-zinc-800 object-cover" loading="lazy">
                                @else
                                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-[#C9A55C]/20 text-[12px] font-semibold text-[#C9A55C]">{{ mb_strtoupper(mb_substr($customerName, 0, 1)) }}</span>
                                @endif
                                <div>
                                    <p class="font-['Poppins'] text-[12px] font-medium text-white">{{ $customerName }}</p>
                                    <p class="text-[11px] text-zinc-500">Pelanggan {{ $branchShort }}</p>
                                </div>
                            </figcaption>
                        </figure>
                    @empty
                        <p class="col-span-full text-center text-sm text-zinc-500">Belum ada ulasan.</p>
                    @endforelse
                </div>
            </div>
        </section>
    </main>

    {{-- ================= FOOTER ================= --}}
    <footer class="border-t border-white/5 pt-14">
        <div class="{{ $container }}">
            <div class="grid gap-10 md:grid-cols-2">
                <div>
                    <img src="{{ asset('images/logo-footer.png') }}" alt="Barberskuy" class="h-[88px] w-auto">
                    <p class="mt-5 max-w-[280px] text-[13px] leading-relaxed text-zinc-400">
                        Sistem manajemen barbershop untuk pelanggan, barber, dan pemilik cabang.
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-8 text-[13px] sm:grid-cols-3 md:justify-items-end">
                    <div>
                        <p class="text-[10px] uppercase tracking-[0.2em] text-zinc-500">Navigasi</p>
                        <ul class="mt-5 space-y-3 text-zinc-200">
                            <li><a href="#home" class="hover:text-[#C9A55C]">Home</a></li>
                            <li><a href="#layanan" class="hover:text-[#C9A55C]">Layanan</a></li>
                            <li><a href="#barber" class="hover:text-[#C9A55C]">Barber</a></li>
                            <li><a href="#tentang" class="hover:text-[#C9A55C]">Tentang</a></li>
                        </ul>
                    </div>
                    <div>
                        <p class="text-[10px] uppercase tracking-[0.2em] text-zinc-500">Akun</p>
                        <ul class="mt-5 space-y-3 text-zinc-200">
                            <li><a href="{{ route('login') }}" class="hover:text-[#C9A55C]">Login</a></li>
                            <li><a href="{{ route('register') }}" class="hover:text-[#C9A55C]">Daftar</a></li>
                            <li><a href="{{ route('booking.create') }}" class="hover:text-[#C9A55C]">Booking</a></li>
                            <li><a href="{{ route('booking.create') }}" class="hover:text-[#C9A55C]">My Booking</a></li>
                        </ul>
                    </div>
                    <div>
                        <p class="text-[10px] uppercase tracking-[0.2em] text-zinc-500">Kontak</p>
                        <ul class="mt-5 space-y-3 text-zinc-200">
                            <li><a href="mailto:halo@barberskuy.com" class="hover:text-[#C9A55C]">halo@barberskuy.com</a></li>
                            <li><a href="tel:0217190123" class="hover:text-[#C9A55C]">021-7190123</a></li>
                            <li>{{ $branches->pluck('city')->map(fn ($c) => str_replace(' Selatan', '', $c))->implode(' · ') }}</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="mt-12 border-t border-white/10 py-6 text-[11px] text-zinc-500">
                © {{ date('Y') }} Barberskuy. Barbershop Knowlage & Utility.
            </div>
        </div>
    </footer>
</body>
</html>
