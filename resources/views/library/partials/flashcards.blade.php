@php
    $field = 'w-full border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm placeholder:text-slate-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none';
    $openBulk = $errors->has('bulk');
    $openForm = ! $openBulk && ($errors->has('question') || $errors->has('answer') || $errors->has('hint'));
@endphp

<section id="flashcards" class="bg-white border border-slate-200/80 rounded-3xl p-8 scroll-mt-28"
         x-data="{ panel: {{ $openBulk ? "'bulk'" : ($openForm ? "'single'" : 'null') }} }">
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h3 class="text-xl font-extrabold text-slate-900">Flashcards in this module</h3>
            <p class="text-xs text-slate-500 mt-1">{{ $flashcards->count() }} {{ \Illuminate\Support\Str::plural('card', $flashcards->count()) }}</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <button type="button" @click="panel = panel === 'single' ? null : 'single'"
                    class="inline-flex items-center gap-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold px-4 py-2.5 rounded-xl transition">
                <x-icon name="plus" class="w-3.5 h-3.5" /> Add flashcard
            </button>
            <button type="button" @click="panel = panel === 'bulk' ? null : 'bulk'"
                    class="inline-flex items-center gap-1.5 border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold px-4 py-2.5 rounded-xl transition">
                Add several
            </button>
        </div>
    </div>

    <form x-show="panel === 'single'" x-cloak x-transition method="POST" action="{{ route('modules.flashcards.store', $module) }}"
          class="mt-6 bg-slate-50 border border-slate-200/70 rounded-2xl p-5 space-y-4">
        @csrf
        <div>
            <label for="fc-question" class="block text-xs font-semibold text-slate-700 mb-1.5">Question</label>
            <textarea id="fc-question" name="question" rows="2" required placeholder="What does a stack's pop operation do?"
                      class="{{ $field }}">{{ $openForm ? old('question') : '' }}</textarea>
            @if($openForm) @error('question') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror @endif
        </div>
        <div>
            <label for="fc-answer" class="block text-xs font-semibold text-slate-700 mb-1.5">Answer</label>
            <textarea id="fc-answer" name="answer" rows="3" required placeholder="Removes and returns the item on top of the stack."
                      class="{{ $field }}">{{ $openForm ? old('answer') : '' }}</textarea>
            @if($openForm) @error('answer') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror @endif
        </div>
        <div>
            <label for="fc-hint" class="block text-xs font-semibold text-slate-700 mb-1.5">Hint <span class="font-normal text-slate-400">(optional)</span></label>
            <input id="fc-hint" type="text" name="hint" maxlength="255" value="{{ $openForm ? old('hint') : '' }}" placeholder="Think LIFO" class="{{ $field }}">
            @if($openForm) @error('hint') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror @endif
        </div>
        <div class="flex items-center gap-3">
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition">Save flashcard</button>
            <button type="button" @click="panel = null" class="text-sm font-medium text-slate-500 hover:text-slate-800">Cancel</button>
        </div>
    </form>

    <form x-show="panel === 'bulk'" x-cloak x-transition method="POST" action="{{ route('modules.flashcards.bulk', $module) }}"
          class="mt-6 bg-slate-50 border border-slate-200/70 rounded-2xl p-5 space-y-4">
        @csrf
        <div>
            <label for="fc-bulk" class="block text-xs font-semibold text-slate-700 mb-1.5">One card per line</label>
            <textarea id="fc-bulk" name="bulk" rows="7" required
                      placeholder="What is LIFO? | Last In, First Out | Stacks&#10;What is FIFO? | First In, First Out | Queues&#10;Time to push onto a stack? | O(1)"
                      class="{{ $field }} font-mono text-xs leading-relaxed">{{ $openBulk ? old('bulk') : '' }}</textarea>
            <p class="text-[11px] text-slate-400 mt-1.5">Format: <span class="font-mono">question | answer | hint</span>. The hint is optional. Questions already in this module are skipped.</p>
            @error('bulk') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>
        <div class="flex items-center gap-3">
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition">Add cards</button>
            <button type="button" @click="panel = null" class="text-sm font-medium text-slate-500 hover:text-slate-800">Cancel</button>
        </div>
    </form>

    @if($flashcards->isEmpty())
        <div class="mt-6 border border-dashed border-slate-300 rounded-2xl px-6 py-10 text-center">
            <p class="text-sm font-semibold text-slate-800">No flashcards in this module yet</p>
            <p class="text-xs text-slate-500 mt-1">Add your first card to start building study material for it.</p>
        </div>
    @else
        <ul class="mt-6 space-y-3">
            @foreach($flashcards as $card)
                <li class="border border-slate-200/80 rounded-2xl p-5" x-data="{ editing: false }">
                    <div x-show="!editing">
                        <p class="text-sm font-semibold text-slate-900 leading-snug whitespace-pre-line">{{ $card->question }}</p>
                        <p class="text-sm text-slate-600 mt-2 leading-relaxed whitespace-pre-line">{{ $card->answer }}</p>
                        @if($card->hint)
                            <p class="text-xs text-slate-400 mt-2">Hint: {{ $card->hint }}</p>
                        @endif

                        @if($card->isOwnedBy(auth()->id()))
                        <div class="mt-4 flex items-center gap-4 text-xs font-semibold">
                            <button type="button" @click="editing = true" class="text-indigo-600 hover:underline">Edit</button>
                            <form method="POST" action="{{ route('flashcards.destroy', $card) }}" onsubmit="return confirm('Delete this flashcard?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-slate-400 hover:text-red-600 transition">Delete</button>
                            </form>
                        </div>
                        @endif
                    </div>

                    @if($card->isOwnedBy(auth()->id()))
                    <form x-show="editing" x-cloak method="POST" action="{{ route('flashcards.update', $card) }}" class="space-y-3">
                        @csrf
                        @method('PUT')
                        <textarea name="question" rows="2" required aria-label="Question" class="{{ $field }}">{{ $card->question }}</textarea>
                        <textarea name="answer" rows="3" required aria-label="Answer" class="{{ $field }}">{{ $card->answer }}</textarea>
                        <input type="text" name="hint" maxlength="255" value="{{ $card->hint }}" placeholder="Hint (optional)" aria-label="Hint" class="{{ $field }}">
                        <div class="flex items-center gap-3">
                            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold px-4 py-2 rounded-xl transition">Save</button>
                            <button type="button" @click="editing = false" class="text-xs font-medium text-slate-500 hover:text-slate-800">Cancel</button>
                        </div>
                    </form>
                    @endif
                </li>
            @endforeach
        </ul>
    @endif
</section>
