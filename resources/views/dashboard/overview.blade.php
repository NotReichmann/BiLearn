@extends('layouts.bilearn')

@section('content')
<div class="flex items-center justify-between mb-8">
    <div>
        <h1 class="text-3xl font-extrabold text-slate-900">Welcome back, {{ \Illuminate\Support\Str::before($user->name, ' ') }}.</h1>
        <p class="text-sm text-slate-500 mt-1">Here is where your studies stand.</p>
    </div>
    <a href="{{ route('flashcards.create') }}" class="inline-flex items-center gap-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-4 py-2.5 rounded-xl shadow-sm transition">
        <x-icon name="plus" /> Create flashcards
    </a>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-8">
    <div class="bg-white border border-slate-200/80 rounded-3xl p-6">
        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Modules completed</p>
        <p class="mt-3 text-3xl font-extrabold text-slate-900">{{ $completedModules }}<span class="text-base font-medium text-slate-400"> / {{ $totalModules }}</span></p>
    </div>
    <div class="bg-white border border-slate-200/80 rounded-3xl p-6">
        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Overall progress</p>
        <p class="mt-3 text-3xl font-extrabold text-slate-900">{{ $percent }}%</p>
        <div class="mt-3 h-1.5 w-full rounded-full bg-slate-100"><div class="h-full rounded-full bg-indigo-600" style="width: {{ $percent }}%"></div></div>
    </div>
    <div class="bg-white border border-slate-200/80 rounded-3xl p-6">
        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Courses this semester</p>
        <p class="mt-3 text-3xl font-extrabold text-slate-900">{{ $semesterCourses }}</p>
    </div>
    <div class="bg-white border border-slate-200/80 rounded-3xl p-6">
        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Study sets</p>
        <p class="mt-3 text-3xl font-extrabold text-slate-900">{{ $studySetCount }}</p>
    </div>
</div>

<div class="bg-white border border-slate-200/80 rounded-3xl p-6">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-base font-bold text-slate-900">Recent study sets</h2>
        <a href="{{ route('library.index') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-indigo-600 hover:underline">
            Open library <x-icon name="arrow-up-right" class="w-3 h-3" />
        </a>
    </div>

    @forelse($recentSets as $set)
        <a href="{{ route('flashcards.study', $set) }}" class="flex items-center justify-between py-3.5 border-t border-slate-100 first:border-t-0 hover:bg-slate-50/60 -mx-2 px-2 rounded-xl transition">
            <div>
                <p class="text-sm font-semibold text-slate-900">{{ $set->title }}</p>
                <p class="text-xs text-slate-400 mt-0.5">
                    {{ $set->mode === 'quiz' ? 'Quick quiz' : 'Flashcards' }} · {{ $set->modules_count }} {{ \Illuminate\Support\Str::plural('section', $set->modules_count) }} · up to {{ $set->card_limit }} cards · {{ $set->created_at->diffForHumans() }}
                </p>
            </div>
            <x-icon name="arrow-right" class="w-4 h-4 text-slate-400" />
        </a>
    @empty
        <p class="text-sm text-slate-500 py-6">
            No study sets yet.
            <a href="{{ route('flashcards.create') }}" class="font-semibold text-indigo-600 hover:underline">Create your first one</a>.
        </p>
    @endforelse
</div>
@endsection
