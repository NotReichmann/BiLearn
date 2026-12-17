@extends('layouts.bilearn')

@section('content')
@php
    $module = $module ?? null;
    $editing = $module !== null;
    $lessonText = $editing ? \App\Support\LessonText::fromHtml($module->content_html) : '';
    $rich = $editing && \App\Support\LessonText::hasRichFormatting($module->content_html);
    $field = 'w-full border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm placeholder:text-slate-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none';
@endphp

<nav class="text-xs text-slate-500 mb-5" aria-label="Breadcrumb">
    <a href="{{ route('library.index') }}" class="hover:text-indigo-600">Learning library</a>
    <span class="mx-1.5 text-slate-300">/</span>
    <span>{{ $course->title }}</span>
    <span class="mx-1.5 text-slate-300">/</span>
    <span class="text-slate-700">{{ $editing ? 'Edit module' : 'New module' }}</span>
</nav>

<div class="max-w-2xl">
    <h1 class="text-3xl font-extrabold text-slate-900">{{ $editing ? 'Edit module' : 'Add a module' }}</h1>
    <p class="text-sm text-slate-500 mt-2">
        @if($editing)
            Changes are saved to <span class="font-semibold text-slate-700">{{ $course->title }}</span> for everyone.
        @else
            This adds a new module to <span class="font-semibold text-slate-700">{{ $course->title }}</span>, after the existing ones.
        @endif
    </p>

    <form method="POST" action="{{ $editing ? route('modules.update', $module) : route('modules.store', $course) }}"
          class="mt-8 bg-white border border-slate-200/80 rounded-3xl p-8 space-y-5">
        @csrf
        @if($editing) @method('PUT') @endif

        <div>
            <label for="title" class="block text-xs font-semibold text-slate-700 mb-1.5">Title</label>
            <input id="title" type="text" name="title" maxlength="255" required value="{{ old('title', $module?->title) }}"
                   placeholder="e.g. Introduction to HTML" class="{{ $field }}">
            @error('title') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="subtitle" class="block text-xs font-semibold text-slate-700 mb-1.5">Short description <span class="font-normal text-slate-400">(optional)</span></label>
            <input id="subtitle" type="text" name="subtitle" maxlength="255" value="{{ old('subtitle', $module?->subtitle) }}"
                   placeholder="A one-line summary" class="{{ $field }}">
            @error('subtitle') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="content" class="block text-xs font-semibold text-slate-700 mb-1.5">Lesson text <span class="font-normal text-slate-400">(optional)</span></label>
            <textarea id="content" name="content" rows="10" maxlength="30000"
                      placeholder="Write a short overview of the topic..." class="{{ $field }} leading-relaxed">{{ old('content', $lessonText) }}</textarea>
            <p class="text-[11px] text-slate-400 mt-1.5">
                Leave a blank line between paragraphs. Start a line with <span class="font-mono">## </span> for a heading, or <span class="font-mono">- </span> for a bullet.
            </p>
            @if($rich)
                <p class="text-[11px] text-amber-700 mt-1.5">This lesson has extra formatting (such as bold text or code). It stays as it is unless you change the lesson text. If you do, it is rewritten with simple formatting.</p>
            @endif
            @error('content') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="key_idea" class="block text-xs font-semibold text-slate-700 mb-1.5">Key idea <span class="font-normal text-slate-400">(optional)</span></label>
            <textarea id="key_idea" name="key_idea" rows="2" maxlength="500"
                      placeholder="The one thing to remember" class="{{ $field }}">{{ old('key_idea', $module?->key_idea) }}</textarea>
            @error('key_idea') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="w-40">
            <label for="read_time_minutes" class="block text-xs font-semibold text-slate-700 mb-1.5">Read time (min) <span class="font-normal text-slate-400">(optional)</span></label>
            <input id="read_time_minutes" type="number" name="read_time_minutes" min="1" max="180"
                   value="{{ old('read_time_minutes', $module?->read_time_minutes) }}" placeholder="Auto" class="{{ $field }}">
            @error('read_time_minutes') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition">{{ $editing ? 'Save changes' : 'Add module' }}</button>
            <a href="{{ $editing ? route('modules.show', [$course, $module]) : route('library.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-800">Cancel</a>
        </div>
    </form>
</div>
@endsection
