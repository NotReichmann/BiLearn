@extends('layouts.bilearn')

@section('content')
<div x-data="{
    cards: {{ $cards->toJson() }},
    currentIndex: 0,
    flipped: false,
    gotIt: 0,
    studyAgain: 0,
    markCard(known) {
        if (known) this.gotIt++; else this.studyAgain++;
        this.flipped = false;
        if (this.currentIndex < this.cards.length - 1) {
            this.currentIndex++;
        } else {
            alert('Session complete! Got it: ' + this.gotIt + ', Study again: ' + this.studyAgain);
        }
    }
}" @keydown.space.window.prevent="flipped = !flipped" @keydown.1.window="markCard(false)" @keydown.2.window="markCard(true)">

    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900">A little recall. A lasting connection.</h1>
            <p class="text-xs text-slate-500 mt-1">{{ $studySet->title }} · <span x-text="cards.length"></span> flashcards</p>
        </div>
        <a href="{{ route('library.index') }}" class="border border-slate-200 bg-white px-4 py-2 rounded-xl text-xs font-semibold text-slate-700 hover:bg-slate-50">
            End session
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Flashcard Stage -->
        <div class="lg:col-span-2">
            <template x-if="cards.length > 0">
                <div class="bg-white border border-slate-200/80 rounded-3xl p-8 min-h-[340px] flex flex-col justify-between shadow-sm">
                    <div>
                        <div class="flex justify-between text-xs mb-6">
                            <span class="font-bold uppercase tracking-wider text-indigo-600" x-text="cards[currentIndex].module.course.title"></span>
                            <span class="text-slate-400" x-text="cards[currentIndex].module.title"></span>
                        </div>

                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-2">Question</p>
                        <h2 class="text-2xl font-bold text-slate-900 leading-snug" x-text="cards[currentIndex].question"></h2>

                        <div x-show="flipped" x-transition class="mt-8 pt-6 border-t border-slate-100">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-600 mb-2">The Answer</p>
                            <p class="text-base text-slate-700 leading-relaxed" x-text="cards[currentIndex].answer"></p>
                        </div>
                    </div>

                    <div class="flex justify-end mt-6">
                        <button type="button" @click="flipped = !flipped" class="text-xs font-semibold text-indigo-600 hover:underline">
                            <span x-text="flipped ? '↻ Hide answer' : '↻ Reveal answer'"></span>
                        </button>
                    </div>
                </div>
            </template>

            <!-- Action Buttons -->
            <div class="grid grid-cols-2 gap-4 mt-5">
                <button type="button" @click="markCard(false)" class="bg-white border border-slate-200 hover:bg-slate-50 rounded-2xl py-4 text-center transition">
                    <p class="text-sm font-bold text-slate-800">↻ Study again</p>
                    <p class="text-[11px] text-slate-400 mt-0.5">1 · I need more practice</p>
                </button>
                <button type="button" @click="markCard(true)" class="bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl py-4 text-center transition">
                    <p class="text-sm font-bold">✓ Got it</p>
                    <p class="text-[11px] text-indigo-200 mt-0.5">2 · I remembered this</p>
                </button>
            </div>
        </div>

        <!-- Right Session Stats -->
        <div class="space-y-4">
            <div class="bg-white border border-slate-200/80 rounded-3xl p-6">
                <h3 class="text-sm font-bold text-slate-900 mb-4">Your session</h3>
                <p class="text-3xl font-extrabold text-slate-900">
                    <span x-text="gotIt + studyAgain"></span> <span class="text-lg font-medium text-slate-400">/ <span x-text="cards.length"></span></span>
                </p>
                <p class="text-xs text-slate-400 mt-1 mb-5">cards reviewed so far</p>

                <div class="space-y-2.5 text-xs border-t border-slate-100 pt-4">
                    <div class="flex justify-between">
                        <span class="text-emerald-600 font-medium">Got it</span>
                        <span class="font-bold text-slate-800" x-text="gotIt"></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-amber-600 font-medium">Study again</span>
                        <span class="font-bold text-slate-800" x-text="studyAgain"></span>
                    </div>
                </div>
            </div>

            <div class="bg-[#ECF3D8] rounded-3xl p-6">
                <p class="text-xs font-bold text-slate-900">Recall beats rereading.</p>
                <p class="text-xs text-slate-600 mt-1 leading-relaxed">Try explaining the answer in your own words before moving on.</p>
            </div>
        </div>
    </div>
</div>
@endsection