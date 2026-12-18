<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Flashcard;
use App\Models\Module;
use App\Models\StudySet;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Throwable;

class FlashcardController extends Controller
{
    public function create()
    {
       
        $courses = Course::with('modules')->get();
        return view('flashcards.create', compact('courses'));
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'mode' => 'required|in:flashcards,quiz',
                'card_limit' => 'required|integer|min:5|max:100',
                'module_ids' => 'required|array|min:1',
                'module_ids.*' => 'exists:modules,id',
            ]);

            $studySet = StudySet::create([
                'user_id' => auth()->id(),
                'title' => $validated['title'],
                'mode' => $validated['mode'],
                'card_limit' => $validated['card_limit'],
            ]);

            $studySet->modules()->sync($validated['module_ids']);

            return redirect()->route('flashcards.study', $studySet);
        } catch (ValidationException $exception) {
            throw $exception;
        } catch (Throwable $exception) {
            report($exception);
            return back()->withInput()->withErrors(['study_set' => 'Unable to create the study set. Please try again.']);
        }
    }

    public function study(StudySet $studySet)
    {
        if ($studySet->user_id !== auth()->id()) {
            abort(403);
        }

        $studySet->load('modules.course');
        $cards = $studySet->getFlashcards();

        return view('flashcards.study', compact('studySet', 'cards'));
    }

    public function add(Request $request, Module $module)
    {
        Flashcard::create($this->cardFields($request) + ['module_id' => $module->id, 'created_by' => $request->user()->id]);

        return $this->backToModule($module)->with('status', 'Flashcard added.');
    }

    public function bulkAdd(Request $request, Module $module)
    {
        $request->validate(['bulk' => ['required', 'string', 'max:30000']]);

        $existing = $module->flashcards()->pluck('question')
            ->map(fn ($q) => mb_strtolower(trim($q)))
            ->flip();

        $added = 0;
        $skipped = 0;

        foreach (preg_split('/\R/u', $request->input('bulk')) as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }

            $parts = array_map('trim', explode('|', $line, 3));
            $question = $parts[0];
            $answer = $parts[1] ?? '';
            $hint = $parts[2] ?? '';

            $key = mb_strtolower($question);
            if ($question === '' || $answer === '' || mb_strlen($question) > 2000 || mb_strlen($answer) > 5000
                || mb_strlen($hint) > 255 || $existing->has($key)) {
                $skipped++;
                continue;
            }

            Flashcard::create([
                'created_by' => $request->user()->id,
                'module_id' => $module->id,
                'question' => $question,
                'answer' => $answer,
                'hint' => $hint !== '' ? $hint : null,
            ]);

            $existing->put($key, true);
            $added++;

            if ($added >= 100) {
                break;
            }
        }

        if ($added === 0) {
            return $this->backToModule($module)->withInput()->withErrors([
                'bulk' => 'No cards were added. Use one card per line in the form: question | answer | optional hint.',
            ]);
        }

        $message = $added.' '.($added === 1 ? 'flashcard' : 'flashcards').' added.';
        if ($skipped > 0) {
            $message .= ' '.$skipped.' '.($skipped === 1 ? 'line was' : 'lines were').' skipped (empty, too long, or a duplicate).';
        }

        return $this->backToModule($module)->with('status', $message);
    }

    public function update(Request $request, Flashcard $flashcard)
    {
        abort_unless($flashcard->isOwnedBy($request->user()->id), 403);

        $flashcard->update($this->cardFields($request));

        return $this->backToModule($flashcard->module)->with('status', 'Flashcard updated.');
    }

    public function destroy(Flashcard $flashcard)
    {
        abort_unless($flashcard->isOwnedBy(auth()->id()), 403);

        $module = $flashcard->module;
        $flashcard->delete();

        return $this->backToModule($module)->with('status', 'Flashcard deleted.');
    }

    private function cardFields(Request $request): array
    {
        $data = $request->validate([
            'question' => ['required', 'string', 'max:2000'],
            'answer' => ['required', 'string', 'max:5000'],
            'hint' => ['nullable', 'string', 'max:255'],
        ]);

        return [
            'question' => trim($data['question']),
            'answer' => trim($data['answer']),
            'hint' => filled($data['hint'] ?? null) ? trim($data['hint']) : null,
        ];
    }

    private function backToModule(Module $module)
    {
        return redirect(route('modules.show', [$module->course_id, $module]).'#flashcards');
    }
}
