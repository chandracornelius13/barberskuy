<x-site-layout title="Booking">
    <div class="mx-auto max-w-3xl px-4 py-10"
         x-data="bookingForm({
             slotsUrl: '{{ route('booking.slots') }}',
             barbers: @js($barbers->map(fn ($b) => ['id' => $b->id, 'branch_id' => $b->branch_id, 'name' => $b->name, 'specialty' => $b->specialty])),
             services: @js($services->map(fn ($s) => ['id' => $s->id, 'name' => $s->name, 'price' => $s->price, 'duration' => $s->duration_minutes])),
             old: {
                 branch_id: '{{ old('branch_id') }}',
                 barber_id: '{{ old('barber_id') }}',
                 date: '{{ old('date') }}',
                 start_time: '{{ old('start_time') }}',
                 services: @js(array_map('intval', old('services', []))),
                 payment_option: '{{ old('payment_option', 'cash') }}',
             },
         })"
         x-init="init()">

        <h1 class="font-['Poppins'] text-3xl font-bold text-white">Booking Online</h1>
        <p class="mt-1 text-sm text-zinc-400">Pilih cabang, barber, layanan, dan jam yang kamu mau.</p>

        @if ($errors->any())
            <div class="mt-6 rounded-lg border border-red-500/30 bg-red-500/10 p-4 text-sm text-red-300">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('booking.store') }}" class="mt-8 space-y-8">
            @csrf

            {{-- 1. Cabang --}}
            <section>
                <h2 class="mb-3 font-semibold text-[#C9A55C]">1. Pilih cabang</h2>
                <div class="grid gap-3 sm:grid-cols-2">
                    @foreach ($branches as $branch)
                        <label class="cursor-pointer rounded-xl border p-4 transition"
                               :class="branchId == {{ $branch->id }} ? 'border-[#C9A55C] bg-[#C9A55C]/10' : 'border-white/10 bg-[#111113] hover:border-white/30'">
                            <input type="radio" name="branch_id" value="{{ $branch->id }}" class="sr-only"
                                   x-model="branchId" @change="barberId = ''; resetSlots()">
                            <p class="font-medium text-white">{{ $branch->name }}</p>
                            <p class="text-xs text-zinc-400">{{ $branch->address }}</p>
                        </label>
                    @endforeach
                </div>
            </section>

            {{-- 2. Barber --}}
            <section x-show="branchId" x-cloak>
                <h2 class="mb-3 font-semibold text-[#C9A55C]">2. Pilih barber</h2>
                <div class="grid gap-3 sm:grid-cols-2">
                    <template x-for="barber in filteredBarbers" :key="barber.id">
                        <label class="cursor-pointer rounded-xl border p-4 transition"
                               :class="barberId == barber.id ? 'border-[#C9A55C] bg-[#C9A55C]/10' : 'border-white/10 bg-[#111113] hover:border-white/30'">
                            <input type="radio" name="barber_id" :value="barber.id" class="sr-only"
                                   x-model="barberId" @change="loadSlots()">
                            <p class="font-medium text-white" x-text="barber.name"></p>
                            <p class="text-xs text-zinc-400" x-text="barber.specialty"></p>
                        </label>
                    </template>
                    <p x-show="filteredBarbers.length === 0" class="text-sm text-zinc-500">Belum ada barber di cabang ini.</p>
                </div>
            </section>

            {{-- 3. Layanan --}}
            <section>
                <h2 class="mb-3 font-semibold text-[#C9A55C]">3. Pilih layanan</h2>
                <div class="grid gap-3 sm:grid-cols-2">
                    <template x-for="service in services" :key="service.id">
                        <label class="flex cursor-pointer items-center justify-between gap-3 rounded-xl border p-4 transition"
                               :class="selected.includes(service.id) ? 'border-[#C9A55C] bg-[#C9A55C]/10' : 'border-white/10 bg-[#111113] hover:border-white/30'">
                            <div>
                                <p class="font-medium text-white" x-text="service.name"></p>
                                <p class="text-xs text-zinc-400" x-text="service.duration + ' menit'"></p>
                            </div>
                            <p class="text-sm font-semibold text-[#C9A55C]" x-text="rupiah(service.price)"></p>
                            <input type="checkbox" name="services[]" :value="service.id" class="sr-only"
                                   x-model.number="selected" @change="loadSlots()">
                        </label>
                    </template>
                </div>
            </section>

            {{-- 4. Tanggal & jam --}}
            <section>
                <h2 class="mb-3 font-semibold text-[#C9A55C]">4. Pilih tanggal & jam</h2>

                <input type="date" name="date" x-model="date" min="{{ now()->toDateString() }}" @change="loadSlots()"
                       class="rounded-lg border border-white/10 bg-[#111113] px-4 py-2 text-white focus:border-[#C9A55C] focus:ring-[#C9A55C]">

                <div class="mt-4">
                    <p x-show="!barberId || !selected.length || !date" class="text-sm text-zinc-500">
                        Pilih barber, layanan, dan tanggal untuk melihat jam yang tersedia.
                    </p>
                    <p x-show="loading" class="text-sm text-zinc-400">Memuat jam...</p>
                    <p x-show="searched && !loading && slots.length === 0" class="text-sm text-red-300">
                        Tidak ada jam tersedia di tanggal ini. Coba tanggal atau barber lain.
                    </p>

                    <div class="grid grid-cols-3 gap-2 sm:grid-cols-5">
                        <template x-for="slot in slots" :key="slot">
                            <button type="button" @click="time = slot"
                                    class="rounded-lg border py-2 text-sm transition"
                                    :class="time === slot ? 'border-[#C9A55C] bg-[#C9A55C] font-semibold text-black' : 'border-white/10 bg-[#111113] hover:border-[#C9A55C]'"
                                    x-text="slot"></button>
                        </template>
                    </div>
                    <input type="hidden" name="start_time" :value="time">
                </div>
            </section>

            {{-- 5. Metode pembayaran --}}
            <section>
                <h2 class="mb-3 font-semibold text-[#C9A55C]">5. Metode pembayaran</h2>
                <div class="grid gap-3 sm:grid-cols-2">
                    @foreach ([
                        'cash' => ['Bayar di tempat', 'Bayar langsung di barbershop setelah selesai.'],
                        'online' => ['Bayar online', 'QRIS, transfer bank (VA), atau e-wallet lewat Midtrans.'],
                    ] as $value => [$label, $desc])
                        <label class="cursor-pointer rounded-xl border p-4 transition"
                               :class="paymentOption === '{{ $value }}' ? 'border-[#C9A55C] bg-[#C9A55C]/10' : 'border-white/10 bg-[#111113] hover:border-white/30'">
                            <input type="radio" name="payment_option" value="{{ $value }}" class="sr-only" x-model="paymentOption">
                            <p class="font-medium text-white">{{ $label }}</p>
                            <p class="mt-1 text-xs text-zinc-400">{{ $desc }}</p>
                        </label>
                    @endforeach
                </div>
            </section>

            {{-- Ringkasan --}}
            <section class="rounded-xl border border-white/10 bg-[#111113] p-5">
                <div class="flex justify-between text-sm text-zinc-400">
                    <span>Durasi</span><span x-text="minutes + ' menit'"></span>
                </div>
                <div class="mt-2 flex justify-between text-lg font-semibold text-white">
                    <span>Total</span><span class="text-[#C9A55C]" x-text="rupiah(total)"></span>
                </div>
                <button type="submit" :disabled="!branchId || !barberId || !selected.length || !date || !time"
                        class="mt-5 w-full rounded-lg bg-[#C9A55C] py-3 font-semibold text-black transition hover:brightness-110 disabled:cursor-not-allowed disabled:opacity-40">
                    Konfirmasi Booking
                </button>
            </section>
        </form>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('bookingForm', (cfg) => ({
                barbers: cfg.barbers,
                services: cfg.services,
                branchId: cfg.old.branch_id,
                barberId: cfg.old.barber_id,
                selected: cfg.old.services,
                date: cfg.old.date,
                time: cfg.old.start_time,
                paymentOption: cfg.old.payment_option,
                slots: [],
                loading: false,
                searched: false,

                init() {
                    // Kalau halaman dimuat ulang karena error validasi, isi lagi daftar jamnya.
                    if (this.barberId && this.date && this.selected.length) this.loadSlots(true);
                },

                get filteredBarbers() {
                    return this.barbers.filter(b => b.branch_id == this.branchId);
                },
                get total() {
                    return this.services.filter(s => this.selected.includes(s.id)).reduce((t, s) => t + s.price, 0);
                },
                get minutes() {
                    return this.services.filter(s => this.selected.includes(s.id)).reduce((t, s) => t + s.duration, 0);
                },

                rupiah(n) {
                    return 'Rp ' + Number(n).toLocaleString('id-ID');
                },

                resetSlots() {
                    this.slots = [];
                    this.time = '';
                    this.searched = false;
                },

                async loadSlots(keepTime = false) {
                    if (!keepTime) this.resetSlots();
                    if (!this.barberId || !this.date || !this.selected.length) return;

                    this.loading = true;
                    const params = new URLSearchParams({ barber_id: this.barberId, date: this.date });
                    this.selected.forEach(id => params.append('services[]', id));

                    try {
                        const res = await fetch(cfg.slotsUrl + '?' + params, { headers: { Accept: 'application/json' } });
                        if (res.ok) this.slots = (await res.json()).slots;
                    } finally {
                        this.loading = false;
                        this.searched = true;
                    }
                },
            }));
        });
    </script>
</x-site-layout>