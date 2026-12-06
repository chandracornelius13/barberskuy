<button {{ $attributes->merge([
    'type' => 'submit',
    'class' => 'flex w-full items-center justify-center gap-2 rounded-lg bg-[#C9A55C] px-4 py-2.5 text-[13px] font-medium text-black transition hover:bg-[#d8b873] focus:outline-none focus:ring-2 focus:ring-[#C9A55C]/50',
]) }}>
    {{ $slot }}
</button>