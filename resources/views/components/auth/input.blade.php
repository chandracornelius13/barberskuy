@props(['label', 'name'])

<div>
    <label for="{{ $name }}" class="mb-2 block text-[11px] font-semibold text-white">{{ $label }}</label>

    <input
        id="{{ $name }}"
        name="{{ $name }}"
        {{ $attributes->merge([
            'type' => 'text',
            'class' => 'block w-full rounded-xl border border-white/10 bg-[#111113] px-3.5 py-2.5 text-[13px] text-white placeholder-zinc-500 transition focus:border-[#C9A55C] focus:outline-none focus:ring-1 focus:ring-[#C9A55C]',
        ]) }}
    >

    @error($name)
        <p class="mt-2 text-[12px] text-red-400">{{ $message }}</p>
    @enderror
</div>