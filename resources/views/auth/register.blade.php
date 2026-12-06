<x-guest-layout>
    <h1 class="font-['Poppins'] text-[22px] font-semibold tracking-tight text-white">Buat akun Barberskuy</h1>
    <p class="mt-2 text-[12px] text-zinc-400">Booking lebih cepat, riwayat tersimpan rapi.</p>

    <form method="POST" action="{{ route('register') }}" class="mt-8 space-y-4">
        @csrf

        <x-auth.input name="name" label="Nama lengkap" :value="old('name')"
            placeholder="Nama Anda" required autofocus autocomplete="name" />

        <x-auth.input name="email" label="Email" type="email" :value="old('email')"
            placeholder="nama@email.com" required autocomplete="username" />

        <x-auth.input name="password" label="Password" type="password"
            placeholder="Minimal 8 karakter" required autocomplete="new-password" />

        <x-auth.input name="password_confirmation" label="Konfirmasi password" type="password"
            placeholder="Ulangi password" required autocomplete="new-password" />

        <div class="pt-1">
            <x-auth.button>
                Daftar
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6"/>
                </svg>
            </x-auth.button>
        </div>
    </form>

    <p class="mt-6 text-center text-[11px] text-zinc-500">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="text-[#C9A55C] hover:underline">Masuk</a>
    </p>
</x-guest-layout>