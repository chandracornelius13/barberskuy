@php
    $statusStyle = [
        'pending' => 'bg-yellow-500/15 text-yellow-300',
        'confirmed' => 'bg-blue-500/15 text-blue-300',
        'completed' => 'bg-green-500/15 text-green-300',
        'cancelled' => 'bg-red-500/15 text-red-300',
    ];
@endphp

<x-site-layout title="My Booking">
    <div class="mx-auto max-w-3xl px-4 py-10">
        <div class="flex items-center justify-between">
            <h1 class="font-['Poppins'] text-3xl font-bold text-white">My Booking</h1>
            <a href="{{ route('booking.create') }}"
               class="rounded-lg bg-[#C9A55C] px-4 py-2 text-sm font-semibold text-black hover:brightness-110">Booking Baru</a>
        </div>

        @if (session('status'))
            <div class="mt-6 rounded-lg border border-green-500/30 bg-green-500/10 p-4 text-sm text-green-300">
                {{ session('status') }}
            </div>
        @endif

        <div class="mt-8 space-y-4">
            @forelse ($reservations as $reservation)
                <div class="rounded-xl border border-white/10 bg-[#111113] p-5">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="font-semibold text-white">{{ $reservation->branch->name }}</p>
                            <p class="text-sm text-zinc-400">
                                {{ $reservation->reservation_date->locale('id')->translatedFormat('l, d F Y') }}
                                &middot; {{ substr($reservation->start_time, 0, 5) }} - {{ substr($reservation->end_time, 0, 5) }}
                            </p>
                        </div>
                        <span class="rounded-full px-3 py-1 text-xs font-medium {{ $statusStyle[$reservation->status] ?? '' }}">
                            {{ \App\Models\Reservation::STATUS_LABELS[$reservation->status] ?? $reservation->status }}
                        </span>
                    </div>

                    <p class="mt-3 text-sm text-zinc-300">Barber: {{ $reservation->barber->name }}</p>
                    <p class="text-sm text-zinc-400">
                        {{ $reservation->details->map(fn ($d) => $d->service->name)->join(', ') }}
                    </p>

                    <p class="mt-3 text-right font-semibold text-[#C9A55C]">
                        Rp {{ number_format($reservation->total_price, 0, ',', '.') }}
                    </p>
                </div>
            @empty
                <div class="rounded-xl border border-dashed border-white/10 p-10 text-center text-zinc-500">
                    Kamu belum punya booking.
                </div>
            @endforelse
        </div>
    </div>
</x-site-layout>