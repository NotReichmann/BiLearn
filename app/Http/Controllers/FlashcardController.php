<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\StudySet;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Throwable;

class FlashcardController extends Controller
{
    public function create()
    {
        // Load all courses with their modules so students can mix sections across courses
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
}