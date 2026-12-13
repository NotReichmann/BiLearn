@extends('layouts.bilearn')

@section('content')
<div x-data="{
    allCards: {{ $cards->toJson() }},
    cards: {{ $cards->toJson() }},
    currentIndex: 0,
    flipped: false,
    ended: false,
    results: [],
    get gotIt() { return this.results.filter(r => r === 'got').length },
    get studyAgain() { return this.results.filter(r => r === 'again').length },
    get reviewed() { return this.gotIt + this.studyAgain },
    get notSeen() { return this.cards.length - this.reviewed },
    get progress() { return this.cards.length ? Math.round((this.reviewed / this.cards.length) * 100) : 0 },
    markCard(known) {
        if (this.ended || this.cards.length === 0) return;
        this.results[this.currentIndex] = known ? 'got' : 'again';
        this.flipped = false;
        if (this.currentIndex < this.cards.length - 1) {
            this.currentIndex++;
        } else {
            this.ended = true;
        }
    },
    go(delta) {
        if (this.ended || this.cards.length === 0) return;
        const next = this.currentIndex + delta;
        if (next < 0 || next > this.cards.length - 1) return;
        this.currentIndex = next;
        this.flipped = false;
    },
    get groups() {
        const map = new Map();
        for (const card of this.allCards) {
            const course = card.module.course.title;
            if (!map.has(course)) map.set(course, new Set());
            map.get(course).add(card.module.title);
        }
        return [...map].map(([course, mods]) => ({ course, modules: [...mods] }));
    },
    endSession() { this.ended = true; this.flipped = false; },
    restart(onlyMissed) {
        if (onlyMissed) {
            this.cards = this.cards.filter((card, i) => this.results[i] === 'again');
        } else {
            this.cards = this.allCards;
        }
        this.results = [];
        this.currentIndex = 0;
        this.flipped = false;
        this.ended = false;
    }
}"
     @keydown.space.window.prevent="if (!ended) flipped = !flipped"
     @keydown.1.window="markCard(false)"
     @keydown.2.window="markCard(true)"
     @keydown.arrow-left.window="go(-1)"
     @keydown.arrow-right.window="go(1)">

    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900">A little recall. A lasting connection.</h1>
            <p class="text-xs text-slate-500 mt-1">{{ $studySet->title }} · <span x-text="cards.length + (cards.length === 1 ? ' flashcard' : ' flashcards')"></span></p>
        </div>
        <button type="button" x-show="!ended" @click="endSession()" class="border border-slate-200 bg-white px-4 py-2 rounded-xl text-xs font-semibold text-slate-700 hover:bg-slate-50">
            End session
        </button>
        <a x-show="ended" x-cloak href="{{ route('library.index') }}" class="border border-slate-200 bg-white px-4 py-2 rounded-xl text-xs font-semibold text-slate-700 hover:bg-slate-50">
            Back to library
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2">
            {{-- Progress --}}
            <div class="mb-4" x-show="!ended">
                <div class="flex justify-between text-xs text-slate-500 mb-2">
                    <span class="font-medium text-slate-700">Card <span x-text="Math.min(currentIndex + 1, cards.length)"></span> of <span x-text="cards.length"></span></span>
                    <span><span x-text="reviewed"></span> reviewed · <span x-text="notSeen"></span> to go</span>
                </div>
                <div class="h-1.5 w-full rounded-full bg-slate-200/70"><div class="h-full rounded-full bg-indigo-600 transition-all" :style="`width: ${progress}%`"></div></div>
            </div>

            {{-- Flashcard stage --}}
            <template x-if="!ended && cards.length > 0">
                <div>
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
                                <p x-show="cards[currentIndex].hint" class="mt-3 text-xs text-slate-400" x-text="cards[currentIndex].hint"></p>
                            </div>
                        </div>

                        <div class="flex justify-end mt-6">
                            <button type="button" @click="flipped = !flipped" class="inline-flex items-center gap-1.5 text-xs font-semibold text-indigo-600 hover:underline">
                                <x-icon name="rotate-ccw" class="w-3.5 h-3.5" />
                                <span x-text="flipped ? 'Hide answer' : 'Reveal answer'"></span>
                            </button>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mt-5">
                        <button type="button" @click="markCard(false)" class="bg-white border border-slate-200 hover:bg-slate-50 rounded-2xl py-4 text-center transition">
                            <p class="text-sm font-bold text-slate-800 inline-flex items-center justify-center gap-1.5"><x-icon name="rotate-ccw" /> Study again</p>
                            <p class="text-[11px] text-slate-400 mt-0.5">1 · I need more practice</p>
                        </button>
                        <button type="button" @click="markCard(true)" class="bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl py-4 text-center transition">
                            <p class="text-sm font-bold inline-flex items-center justify-center gap-1.5"><x-icon name="check" /> Got it</p>
                            <p class="text-[11px] text-indigo-200 mt-0.5">2 · I remembered this</p>
                        </button>
                    </div>
                </div>
            </template>

            <template x-if="!ended && cards.length === 0">
                <div class="bg-white border border-slate-200/80 rounded-3xl p-8 text-sm text-slate-500">
                    This set has no flashcards yet. Pick sections that have cards, or add some to the modules first.
                </div>
            </template>

            {{-- Session summary --}}
            <template x-if="ended">
                <div class="bg-white border border-slate-200/80 rounded-3xl p-8 shadow-sm">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-indigo-600">Session summary</p>
                    <h2 class="mt-2 text-2xl font-bold text-slate-900" x-text="notSeen === 0 ? 'Session complete.' : 'Session ended.'"></h2>
                    <p class="mt-1 text-sm text-slate-500" x-text="reviewed === 0 ? 'You did not review any cards this time.' : `You reviewed ${reviewed} of ${cards.length} cards.`"></p>

                    <div class="mt-6 grid grid-cols-3 gap-4">
                        <div class="rounded-2xl bg-emerald-50 p-4">
                            <p class="text-3xl font-extrabold text-emerald-700" x-text="gotIt"></p>
                            <p class="text-xs font-medium text-emerald-700 mt-1">Got it</p>
                        </div>
                        <div class="rounded-2xl bg-amber-50 p-4">
                            <p class="text-3xl font-extrabold text-amber-700" x-text="studyAgain"></p>
                            <p class="text-xs font-medium text-amber-700 mt-1">Study again</p>
                        </div>
                        <div class="rounded-2xl bg-slate-50 p-4">
                            <p class="text-3xl font-extrabold text-slate-700" x-text="notSeen"></p>
                            <p class="text-xs font-medium text-slate-500 mt-1">Not seen</p>
                        </div>
                    </div>

                    <div class="mt-8 flex flex-wrap gap-3">
                        <button type="button" x-show="studyAgain > 0" @click="restart(true)"
                                class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition">
                            <x-icon name="rotate-ccw" /> Review <span x-text="studyAgain"></span> missed
                        </button>
                        <button type="button" @click="restart(false)"
                                class="border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-sm font-semibold px-5 py-2.5 rounded-xl transition">
                            Study the whole set again
                        </button>
                        <a href="{{ route('library.index') }}" class="border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-sm font-semibold px-5 py-2.5 rounded-xl transition">
                            Back to library
                        </a>
                    </div>
                </div>
            </template>

            <div class="mt-4 flex items-center justify-between text-[11px] text-slate-400" x-show="!ended">
                <button type="button" @click="go(-1)" :disabled="currentIndex === 0"
                        class="inline-flex items-center gap-1 hover:text-slate-700 disabled:opacity-40 disabled:cursor-not-allowed">
                    <x-icon name="arrow-left" class="w-3 h-3" /> Previous card
                </button>
                <span>Space flip · 1 study again · 2 got it</span>
                <button type="button" @click="go(1)" :disabled="currentIndex >= cards.length - 1"
                        class="inline-flex items-center gap-1 hover:text-slate-700 disabled:opacity-40 disabled:cursor-not-allowed">
                    Next card <x-icon name="arrow-right" class="w-3 h-3" />
                </button>
            </div>
        </div>

        {{-- Right: session stats --}}
        <div class="space-y-4">
            <div class="bg-white border border-slate-200/80 rounded-3xl p-6">
                <h3 class="text-sm font-bold text-slate-900 mb-4">Your session</h3>
                <p class="text-3xl font-extrabold text-slate-900">
                    <span x-text="reviewed"></span> <span class="text-lg font-medium text-slate-400">/ <span x-text="cards.length"></span></span>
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
                    <div class="flex justify-between">
                        <span class="text-slate-500 font-medium">Not seen yet</span>
                        <span class="font-bold text-slate-800" x-text="notSeen"></span>
                    </div>
                </div>
            </div>

            <div class="bg-white border border-slate-200/80 rounded-3xl p-6">
                <h3 class="text-sm font-bold text-slate-900 mb-4">In this set</h3>
                <template x-for="g in groups" :key="g.course">
                    <div class="mb-3 last:mb-0">
                        <p class="text-sm font-semibold text-slate-900" x-text="g.course"></p>
                        <ul class="mt-1 space-y-0.5">
                            <template x-for="m in g.modules" :key="m">
                                <li class="text-xs text-slate-500" x-text="m"></li>
                            </template>
                        </ul>
                    </div>
                </template>
            </div>

            <div class="bg-[#ECF3D8] rounded-3xl p-6">
                <p class="text-xs font-bold text-slate-900">Recall beats rereading.</p>
                <p class="text-xs text-slate-600 mt-1 leading-relaxed">Try explaining the answer in your own words before moving on.</p>
            </div>
        </div>
    </div>
</div>
@endsection
