@extends('layouts.bilearn')

@section('content')
@php
    $uid = auth()->id();
    $isDone = fn ($m) => $m->users->contains(fn ($u) => $u->id === $uid && (bool) $u->pivot->is_completed);
    $current = $course->modules->firstWhere('id', $module->id) ?? $module;
    $completed = $isDone($current);
    $doneCount = $course->modules->filter($isDone)->count();
    $total = $course->modules->count();
    $percent = $total > 0 ? round($doneCount / $total * 100) : 0;
    $number = fn ($m) => str_pad($m->order_number, 2, '0', STR_PAD_LEFT);
@endphp

{{-- Breadcrumb --}}
<nav class="text-xs text-slate-500 mb-5" aria-label="Breadcrumb">
    <a href="{{ route('library.index') }}" class="hover:text-indigo-600">Learning library</a>
    <span class="mx-1.5 text-slate-300">/</span>
    <span>{{ $course->title }}</span>
    <span class="mx-1.5 text-slate-300">/</span>
    <span class="text-slate-700">Module {{ $number($module) }}</span>
</nav>

{{-- Course header --}}
<div class="flex items-start justify-between gap-4 mb-8">
    <div>
        <div class="flex items-center gap-3">
            <h1 class="text-3xl font-extrabold text-slate-900">{{ $course->title }}</h1>
            <span class="bg-indigo-50 text-indigo-600 text-xs font-bold px-2.5 py-1 rounded-lg">{{ $course->sks }} SKS</span>
        </div>
        <p class="text-xs text-slate-500 mt-2">
            {{ $course->code }}
            @if($course->major) · {{ $course->major->name }} @endif
            · Semester {{ $course->semester }}
        </p>
    </div>
    <a href="{{ route('flashcards.create') }}" class="inline-flex items-center gap-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-4 py-2.5 rounded-xl shadow-sm transition shrink-0">
        <x-icon name="plus" /> Create flashcards
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-[250px_1fr] gap-6 items-start">
    {{-- Course modules --}}
    <aside class="bg-white border border-slate-200/80 rounded-3xl p-5 lg:sticky lg:top-[108px]">
        <h2 class="text-base font-bold text-slate-900">Course modules</h2>
        <p class="text-xs text-slate-500 mt-3">{{ $doneCount }} of {{ $total }} completed</p>
        <div class="mt-2 h-1.5 w-full rounded-full bg-slate-100">
            <div class="h-full rounded-full bg-indigo-600" style="width: {{ $percent }}%"></div>
        </div>

        <nav class="mt-4 space-y-0.5" aria-label="Course modules">
            @foreach($course->modules as $item)
                @php
                    $active = $item->id === $module->id;
                    $done = $isDone($item);
                @endphp
                <a href="{{ route('modules.show', [$course, $item]) }}"
                   @if($active) aria-current="page" @endif
                   class="flex items-center gap-2.5 px-2.5 py-2.5 rounded-lg text-xs transition
                          {{ $active ? 'bg-indigo-50 text-indigo-600 font-semibold' : 'text-slate-600 hover:bg-slate-50' }}">
                    @if($done)
                        <x-icon name="check" class="w-3.5 h-3.5 shrink-0 text-indigo-600" />
                    @else
                        <span class="w-3.5 shrink-0 text-[11px] text-slate-400">{{ $number($item) }}</span>
                    @endif
                    <span class="truncate">{{ $item->title }}</span>
                </a>
            @endforeach
        </nav>

        <a href="{{ route('modules.create', $course) }}"
           class="mt-4 flex items-center justify-center gap-1.5 border border-dashed border-slate-300 hover:border-indigo-400 hover:text-indigo-600 text-slate-500 text-xs font-semibold rounded-xl py-2.5 transition">
            <x-icon name="plus" class="w-3.5 h-3.5" /> Add module
        </a>
    </aside>

    {{-- Module content --}}
    <div class="min-w-0 space-y-6">
    <article class="bg-white border border-slate-200/80 rounded-3xl p-8 min-w-0">
        <div class="flex items-center justify-between text-[11px]">
            <span class="font-bold uppercase tracking-wider text-indigo-600">Module {{ $number($module) }}</span>
            <span class="text-slate-400">
                {{ $module->read_time_minutes }} min read
                @if($module->updated_at) · Updated {{ $module->updated_at->format('M j') }} @endif
            </span>
        </div>

        <div class="mt-4 flex justify-end items-center gap-4">
            <a href="{{ route('modules.edit', $module) }}" class="text-xs font-semibold text-indigo-600 hover:underline">Edit module</a>
            <form method="POST" action="{{ route('modules.destroy', $module) }}"
                  onsubmit="return confirm('Delete this module? Its flashcards and everyone\'s progress on it will be deleted too. This cannot be undone.')">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-xs font-semibold text-slate-400 hover:text-red-600 transition">Delete module</button>
            </form>
        </div>

        <h2 class="mt-2 text-3xl font-extrabold text-slate-900">{{ $module->title }}</h2>
        @if($module->subtitle)
            <p class="mt-4 pb-6 border-b border-slate-100 text-sm text-slate-500">{{ $module->subtitle }}</p>
        @endif

        <div class="module-content mt-6">
            {!! $module->content_html !!}
        </div>

        @if($module->key_idea)
            <div class="mt-8 bg-indigo-50/70 rounded-2xl p-5">
                <p class="text-[10px] font-bold uppercase tracking-wider text-indigo-600">The key idea</p>
                <p class="text-sm text-slate-700 mt-2 leading-relaxed">{{ $module->key_idea }}</p>
            </div>
        @endif

        {{-- Footer: previous / completion / next --}}
        <div class="mt-10 pt-6 border-t border-slate-100 flex items-center justify-between gap-4">
            @if($prevModule)
                <a href="{{ route('modules.show', [$course, $prevModule]) }}"
                   class="inline-flex items-center gap-2 border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-sm font-medium px-4 py-2.5 rounded-xl transition min-w-0">
                    <x-icon name="arrow-left" class="shrink-0" /> <span class="truncate">{{ $prevModule->title }}</span>
                </a>
            @else
                <span></span>
            @endif

            <form method="POST" action="{{ route('modules.complete', $module) }}" class="shrink-0">
                @csrf
                @if($completed)
                    <button type="submit" title="Mark as not completed"
                            class="inline-flex items-center gap-1.5 text-xs font-medium text-emerald-700 hover:text-emerald-800 transition">
                        <x-icon name="check" class="w-3.5 h-3.5" /> Module completed
                    </button>
                @else
                    <button type="submit"
                            class="inline-flex items-center gap-1.5 border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold px-4 py-2.5 rounded-xl transition">
                        Mark as completed
                    </button>
                @endif
            </form>

            @if($nextModule)
                <a href="{{ route('modules.show', [$course, $nextModule]) }}"
                   class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-4 py-2.5 rounded-xl transition shrink-0">
                    Next module <x-icon name="arrow-right" />
                </a>
            @else
                <a href="{{ route('library.index') }}"
                   class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-4 py-2.5 rounded-xl transition shrink-0">
                    Back to library <x-icon name="arrow-right" />
                </a>
            @endif
        </div>
    </article>

    @include('library.partials.flashcards')
    </div>
</div>
@endsection
