@php
    $statusStyle = [
        'pending' => 'bg-yellow-500/15 text-yellow-300',
        'confirmed' => 'bg-blue-500/15 text-blue-300',
        'completed' => 'bg-green-500/15 text-green-300',
        'cancelled' => 'bg-red-500/15 text-red-300',
    ];
    $statusLabel = \App\Models\Reservation::STATUS_LABELS;
    $rupiah = fn ($n) => 'Rp '.number_format($n, 0, ',', '.');
@endphp

<x-site-layout title="Dashboard">
    <div class="mx-auto max-w-5xl px-4 py-10">

        {{-- Sapaan --}}
        <section class="rounded-2xl border border-[#C9A55C]/20 bg-gradient-to-br from-[#C9A55C]/15 via-[#111113] to-[#111113] p-6 sm:p-8">
            <p class="text-[10px] uppercase tracking-[0.2em] text-[#C9A55C]">Dashboard</p>
            <h1 class="mt-3 font-['Poppins'] text-2xl font-bold text-white sm:text-3xl">
                {{ $greeting }}, {{ Str::before($user->name, ' ') }}
            </h1>
            <p class="mt-2 max-w-md text-sm text-zinc-400">
                Siap tampil rapi? Atur jadwal potongmu dan pantau semua bookingmu di sini.
            </p>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ route('booking.create') }}"
                   class="rounded-full bg-[#C9A55C] px-6 py-3 text-[13px] font-medium text-black transition hover:bg-[#d8b873]">
                    Booking Sekarang
                </a>
                <a href="{{ route('booking.index') }}"
                   class="rounded-full border border-white/15 px-6 py-3 text-[13px] font-medium text-white transition hover:border-white/30">
                    Lihat My Booking
                </a>
            </div>
        </section>

        {{-- Statistik --}}
        <section class="mt-6 grid grid-cols-2 gap-3 lg:grid-cols-4">
            @foreach ([
                ['Total Booking', $stats['total']],
                ['Mendatang', $stats['upcoming']],
                ['Selesai', $stats['completed']],
                ['Total Belanja', $rupiah($stats['spent'])],
            ] as [$label, $value])
                <div class="rounded-xl border border-white/10 bg-[#111113] p-5">
                    <p class="text-[10px] uppercase tracking-[0.2em] text-zinc-500">{{ $label }}</p>
                    <p class="mt-3 font-['Poppins'] text-xl font-bold text-white sm:text-2xl">{{ $value }}</p>
                </div>
            @endforeach
        </section>

        <section class="mt-6 grid gap-6 lg:grid-cols-5">

            {{-- Booking berikutnya --}}
            <div class="lg:col-span-3">
                <h2 class="mb-3 font-['Poppins'] font-semibold text-white">Booking berikutnya</h2>

                @if ($next)
                    <div class="rounded-2xl border border-[#C9A55C]/40 bg-[#111113] p-6">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="font-['Poppins'] text-4xl font-bold text-[#C9A55C]">{{ substr($next->start_time, 0, 5) }}</p>
                                <p class="mt-1 text-sm text-zinc-300">
                                    {{ $next->reservation_date->locale('id')->translatedFormat('l, d F Y') }}
                                </p>
                            </div>
                            <span class="rounded-full px-3 py-1 text-xs font-medium {{ $statusStyle[$next->status] ?? '' }}">
                                {{ $statusLabel[$next->status] ?? $next->status }}
                            </span>
                        </div>

                        <dl class="mt-5 space-y-3 border-t border-white/10 pt-5 text-sm">
                            <div class="flex justify-between gap-4">
                                <dt class="text-zinc-500">Cabang</dt>
                                <dd class="text-right text-zinc-200">{{ $next->branch->name }}</dd>
                            </div>
                            <div class="flex justify-between gap-4">
                                <dt class="text-zinc-500">Barber</dt>
                                <dd class="text-right text-zinc-200">{{ $next->barber->name }}</dd>
                            </div>
                            <div class="flex justify-between gap-4">
                                <dt class="text-zinc-500">Layanan</dt>
                                <dd class="text-right text-zinc-200">{{ $next->details->map(fn ($d) => $d->service->name)->join(', ') }}</dd>
                            </div>
                            <div class="flex justify-between gap-4">
                                <dt class="text-zinc-500">Total</dt>
                                <dd class="font-semibold text-[#C9A55C]">{{ $rupiah($next->total_price) }}</dd>
                            </div>
                        </dl>

                        @if ($next->status === 'pending')
                            <p class="mt-4 text-xs text-yellow-300/80">Menunggu konfirmasi dari admin.</p>
                        @endif
                    </div>
                @else
                    <div class="rounded-2xl border border-dashed border-white/10 p-8 text-center">
                        <p class="text-sm text-zinc-400">Belum ada jadwal potong rambut.</p>
                        <a href="{{ route('booking.create') }}"
                           class="mt-4 inline-block rounded-full bg-[#C9A55C] px-6 py-3 text-[13px] font-medium text-black transition hover:bg-[#d8b873]">
                            Buat Booking
                        </a>
                    </div>
                @endif
            </div>

            {{-- Riwayat terakhir --}}
            <div class="lg:col-span-2">
                <div class="mb-3 flex items-center justify-between">
                    <h2 class="font-['Poppins'] font-semibold text-white">Riwayat terakhir</h2>
                    <a href="{{ route('booking.index') }}" class="text-xs text-[#C9A55C] hover:underline">Lihat semua</a>
                </div>

                <div class="space-y-3">
                    @forelse ($recent as $reservation)
                        <div class="rounded-xl border border-white/10 bg-[#111113] p-4">
                            <div class="flex items-center justify-between gap-2">
                                <p class="text-sm font-medium text-white">
                                    {{ $reservation->reservation_date->locale('id')->translatedFormat('d M Y') }}
                                </p>
                                <span class="rounded-full px-2.5 py-0.5 text-[11px] font-medium {{ $statusStyle[$reservation->status] ?? '' }}">
                                    {{ $statusLabel[$reservation->status] ?? $reservation->status }}
                                </span>
                            </div>
                            <p class="mt-1 truncate text-xs text-zinc-400">
                                {{ $reservation->details->map(fn ($d) => $d->service->name)->join(', ') }}
                            </p>
                            <p class="mt-2 text-right text-sm font-semibold text-[#C9A55C]">{{ $rupiah($reservation->total_price) }}</p>
                        </div>
                    @empty
                        <div class="rounded-xl border border-dashed border-white/10 p-6 text-center text-sm text-zinc-500">
                            Belum ada riwayat.
                        </div>
                    @endforelse
                </div>
            </div>
        </section>
    </div>
</x-site-layout>