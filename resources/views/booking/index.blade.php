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
                        Pembayaran: {{ \App\Models\Reservation::PAYMENT_OPTION_LABELS[$reservation->payment_option] ?? '-' }}
                    </p>
                    <p class="text-sm text-zinc-400">
                        {{ $reservation->details->map(fn ($d) => $d->service->name)->join(', ') }}
                    </p>

                    @php
                        $paidPayment = $reservation->payments->firstWhere('status', \App\Models\Payment::STATUS_PAID);
                        $canPay = ! $paidPayment
                            && $reservation->payment_option === \App\Models\Reservation::PAY_ONLINE
                            && in_array($reservation->status, ['pending', 'confirmed']);
                    @endphp

                    @if ($paidPayment)
                        <p class="mt-3 text-sm font-medium text-green-300">
                            Lunas &middot; {{ \App\Models\Payment::METHOD_LABELS[$paidPayment->method] ?? $paidPayment->method }}
                        </p>
                    @elseif ($canPay)
                        <button type="button" data-url="{{ route('booking.pay', $reservation) }}"
                                class="pay-button mt-3 rounded-full bg-[#C9A55C] px-5 py-2 text-[13px] font-medium text-black transition hover:bg-[#d8b873] disabled:opacity-50">
                            Bayar Sekarang
                        </button>
                    @endif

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

    <script src="{{ config('midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
        data-client-key="{{ config('midtrans.client_key') }}"></script>

    <script>
        document.querySelectorAll('.pay-button').forEach((button) => {
            button.addEventListener('click', async () => {
                const label = button.textContent;
                button.disabled = true;
                button.textContent = 'Memproses...';
    
                try {
                    const response = await fetch(button.dataset.url, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json',
                        },
                    });
                    const data = await response.json();
    
                    if (!response.ok) throw new Error(data.message || 'Gagal memulai pembayaran.');
    
                    window.snap.pay(data.token, {
                        onSuccess: () => setTimeout(() => location.reload(), 1500),
                        onPending: () => setTimeout(() => location.reload(), 1500),
                        onError: () => alert('Pembayaran gagal. Silakan coba lagi.'),
                    });
                } catch (error) {
                    alert(error.message);
                } finally {
                    button.disabled = false;
                    button.textContent = label;
                }
            });
        });
    </script>

</x-site-layout>