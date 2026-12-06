<x-guest-layout>
    <h1 class="font-['Poppins'] text-[22px] font-semibold tracking-tight text-white">Masuk ke akun Anda</h1>
    <p class="mt-2 text-[12px] text-zinc-400">Masuk untuk melanjutkan booking dan melihat riwayat Anda.</p>

    {{-- Pesan status dari Laravel (kalau ada) --}}
    @if (session('status'))
        <div class="mt-6 rounded-xl border border-emerald-500/20 bg-emerald-500/10 px-4 py-3 text-[12px] text-emerald-300">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-4">
        @csrf

        <x-auth.input name="email" label="Email" type="email" :value="old('email')"
            placeholder="nama@email.com" required autofocus autocomplete="username" />

        <x-auth.input name="password" label="Password" type="password"
            placeholder="••••••••" required autocomplete="current-password" />

        <div class="pt-1">
            <x-auth.button>
                Login
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6"/>
                </svg>
            </x-auth.button>
        </div>
    </form>

    <p class="mt-6 text-center text-[11px] text-zinc-500">
        Belum punya akun?
        <a href="{{ route('register') }}" class="text-[#C9A55C] hover:underline">Daftar sekarang</a>
    </p>
</x-guest-layout>