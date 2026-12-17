@props(['name' => 'password', 'id' => null, 'placeholder' => '', 'autocomplete' => 'current-password'])

<div x-data="{ show: false }" class="relative">
    <input id="{{ $id ?? $name }}" :type="show ? 'text' : 'password'" name="{{ $name }}" required
           autocomplete="{{ $autocomplete }}" placeholder="{{ $placeholder }}"
           class="w-full h-12 border border-slate-200 rounded-xl pl-4 pr-12 text-sm placeholder:text-slate-400 focus:border-indigo-500 focus:ring-indigo-500">
    <button type="button" @click="show = !show" :aria-label="show ? 'Hide password' : 'Show password'" :aria-pressed="show"
            class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
        <x-icon name="eye" class="w-[18px] h-[18px]" x-show="!show" />
        <x-icon name="eye-off" class="w-[18px] h-[18px]" x-show="show" x-cloak />
    </button>
</div>
