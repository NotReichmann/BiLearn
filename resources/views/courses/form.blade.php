@extends('layouts.bilearn')

@section('content')
@php
    $field = 'w-full border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm placeholder:text-slate-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none';
    // full class names so Tailwind keeps them
    $swatches = [
        'indigo' => 'bg-indigo-600 peer-checked:ring-indigo-600',
        'blue'   => 'bg-blue-600 peer-checked:ring-blue-600',
        'orange' => 'bg-orange-600 peer-checked:ring-orange-600',
        'green'  => 'bg-emerald-600 peer-checked:ring-emerald-600',
        'purple' => 'bg-purple-600 peer-checked:ring-purple-600',
        'amber'  => 'bg-amber-600 peer-checked:ring-amber-600',
    ];
@endphp

<nav class="text-xs text-slate-500 mb-5" aria-label="Breadcrumb">
    <a href="{{ route('library.index') }}" class="hover:text-indigo-600">Learning library</a>
    <span class="mx-1.5 text-slate-300">/</span>
    <span class="text-slate-700">New course</span>
</nav>

<div class="max-w-2xl">
    <h1 class="text-3xl font-extrabold text-slate-900">Add a course</h1>
    <p class="text-sm text-slate-500 mt-2">The course appears in the library for the major and semester you choose. You can add modules to it afterwards.</p>

    @if($majors->isEmpty())
        <div class="mt-8 rounded-xl bg-amber-50 px-4 py-3 text-sm text-amber-800">There are no majors in the database yet, so a course can't be added.</div>
    @else
    <form method="POST" action="{{ route('courses.store') }}" class="mt-8 bg-white border border-slate-200/80 rounded-3xl p-8 space-y-5">
        @csrf

        <div>
            <label for="title" class="block text-xs font-semibold text-slate-700 mb-1.5">Course title</label>
            <input id="title" type="text" name="title" maxlength="255" required value="{{ old('title') }}"
                   placeholder="e.g. Web Programming" class="{{ $field }}">
            @error('title') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label for="code" class="block text-xs font-semibold text-slate-700 mb-1.5">Course code</label>
                <input id="code" type="text" name="code" maxlength="20" required value="{{ old('code') }}"
                       placeholder="e.g. MM102" class="{{ $field }}">
                @error('code') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="sks" class="block text-xs font-semibold text-slate-700 mb-1.5">SKS (credits)</label>
                <input id="sks" type="number" name="sks" min="1" max="10" required value="{{ old('sks', 3) }}" class="{{ $field }}">
                @error('sks') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label for="major_id" class="block text-xs font-semibold text-slate-700 mb-1.5">Major</label>
                <select id="major_id" name="major_id" required class="{{ $field }}">
                    @foreach($majors as $major)
                        <option value="{{ $major->id }}" @selected((int) old('major_id', $defaultMajor) === $major->id)>{{ $major->name }}</option>
                    @endforeach
                </select>
                @error('major_id') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="semester" class="block text-xs font-semibold text-slate-700 mb-1.5">Semester</label>
                <select id="semester" name="semester" required class="{{ $field }}">
                    @for($i = 1; $i <= 8; $i++)
                        <option value="{{ $i }}" @selected((int) old('semester', $defaultSemester) === $i)>Semester {{ $i }}</option>
                    @endfor
                </select>
                @error('semester') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label for="icon_text" class="block text-xs font-semibold text-slate-700 mb-1.5">Icon text <span class="font-normal text-slate-400">(optional, up to 3 characters)</span></label>
                <input id="icon_text" type="text" name="icon_text" maxlength="3" value="{{ old('icon_text') }}" placeholder="Auto" class="{{ $field }}">
                @error('icon_text') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <span class="block text-xs font-semibold text-slate-700 mb-2.5">Color</span>
                <div class="flex items-center gap-3">
                    @foreach($accents as $color)
                        <label class="cursor-pointer" title="{{ ucfirst($color) }}">
                            <input type="radio" name="accent_color" value="{{ $color }}" class="peer sr-only" @checked(old('accent_color', 'indigo') === $color)>
                            <span class="block w-7 h-7 rounded-full {{ $swatches[$color] }} ring-2 ring-offset-2 ring-transparent"></span>
                            <span class="sr-only">{{ ucfirst($color) }}</span>
                        </label>
                    @endforeach
                </div>
                @error('accent_color') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition">Add course</button>
            <a href="{{ route('library.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-800">Cancel</a>
        </div>
    </form>
    @endif
</div>
@endsection
