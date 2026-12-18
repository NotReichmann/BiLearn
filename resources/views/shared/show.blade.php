@extends('layouts.bilearn')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="bg-white border border-slate-200/80 rounded-3xl p-8">
        <p class="text-[11px] font-bold uppercase tracking-wider text-indigo-600">Shared course</p>
        <h1 class="mt-2 text-3xl font-extrabold text-slate-900">{{ $course->title }}</h1>
        <p class="text-xs text-slate-500 mt-2">
            {{ $course->code }} · {{ $course->sks }} SKS · Semester {{ $course->semester }}
            @if($course->major) · {{ $course->major->name }} @endif
            @if($owner) · Shared by {{ $owner->name }} @endif
        </p>

        @if($isOwner)
            <p class="mt-6 text-sm text-slate-600">This is your own course. Anyone with this link can read it and add a copy to their library.</p>
        @elseif($alreadyCopied)
            <p class="mt-6 text-sm text-slate-600">This course is already in your library.</p>
            <a href="{{ route('library.index', ['major_id' => $course->major_id, 'semester' => $course->semester]) }}" class="mt-3 inline-flex text-sm font-semibold text-indigo-600 hover:underline">Open your library</a>
        @else
            <form method="POST" action="{{ route('shared.copy', $token) }}" class="mt-6">
                @csrf
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-5 py-2.5 rounded-xl shadow-sm transition">Add to my library</button>
            </form>
            <p class="text-xs text-slate-500 mt-2">You get your own private copy of the modules and flashcards. You can edit it freely.</p>
        @endif
    </div>

    @forelse($modules as $module)
        <article class="bg-white border border-slate-200/80 rounded-3xl p-8">
            <span class="text-[11px] font-bold uppercase tracking-wider text-indigo-600">Module {{ str_pad($module->order_number, 2, '0', STR_PAD_LEFT) }}</span>
            <h2 class="mt-2 text-2xl font-extrabold text-slate-900">{{ $module->title }}</h2>
            @if($module->subtitle)
                <p class="mt-2 text-sm text-slate-500">{{ $module->subtitle }}</p>
            @endif

            <div class="module-content mt-6">
                {!! $module->content_html !!}
            </div>

            @if($module->flashcards->isNotEmpty())
                <details class="mt-6 border-t border-slate-100 pt-4">
                    <summary class="cursor-pointer text-sm font-semibold text-slate-700">{{ $module->flashcards->count() }} {{ \Illuminate\Support\Str::plural('flashcard', $module->flashcards->count()) }}</summary>
                    <ul class="mt-3 space-y-3">
                        @foreach($module->flashcards as $card)
                            <li class="text-sm">
                                <p class="font-semibold text-slate-900 whitespace-pre-line">{{ $card->question }}</p>
                                <p class="text-slate-600 whitespace-pre-line">{{ $card->answer }}</p>
                            </li>
                        @endforeach
                    </ul>
                </details>
            @endif
        </article>
    @empty
        <div class="bg-white border border-dashed border-slate-300 rounded-3xl p-8 text-center text-sm text-slate-500">This course has no modules yet.</div>
    @endforelse
</div>
@endsection
