{{--
  [FE] Anggota 1 - Input form + label + pesan error
  Cara pakai:
    <x-form-input label="Email" name="email" type="email" placeholder="Email Address Here" />
    <x-form-input label="Nama" name="nama" :value="$user->nama" />
--}}
@props(['label' => null, 'name', 'type' => 'text', 'value' => null])
 
<div>
    @if ($label)
        <label for="{{ $name }}" class="mb-2 block text-sm font-semibold text-primary">{{ $label }}</label>
    @endif
 
    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}"
           value="{{ $type === 'password' ? '' : old($name, $value) }}"
           {{ $attributes->merge(['class' => 'w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary/30']) }}>
 
    @error($name)
        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
    @enderror
</div>
