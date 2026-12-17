<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Major;
use App\Models\Module;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Throwable;

class LibraryController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $majors = Major::all();

        $selectedMajor = $request->integer('major_id') ?: ($user?->major_id ?? $majors->first()?->id);
        $selectedSemester = $request->integer('semester') ?: ($user?->current_semester ?? 3);
        $search = $request->input('search');

        if ($majors->isNotEmpty() && ! $majors->contains('id', $selectedMajor)) {
            $selectedMajor = $majors->first()->id;
        }

        $selectedSemester = max(1, min(8, (int) $selectedSemester));

        $coursesQuery = Course::with('modules')
            ->where('major_id', $selectedMajor)
            ->where('semester', $selectedSemester);

        if ($search) {
            $coursesQuery->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhereHas('modules', fn($mq) => $mq->where('title', 'like', "%{$search}%"));
            });
        }

        try {
            $courses = $coursesQuery->get();
        } catch (Throwable $exception) {
            report($exception);
            return back()->withErrors(['library' => 'Unable to load the learning library. Please try again.']);
        }
        $totalSks = $courses->sum('sks');
        $maxSks = 24;

        return view('library.index', compact(
            'courses', 'majors', 'selectedMajor', 'selectedSemester', 'totalSks', 'maxSks', 'search'
        ));
    }

    public function showModule(Course $course, Module $module)
    {
        if ($module->course_id !== $course->id) {
            abort(404);
        }

        $course->load('modules.users', 'major');
        $nextModule = $course->modules->where('order_number', '>', $module->order_number)->first();
        $prevModule = $course->modules->where('order_number', '<', $module->order_number)->last();

        $flashcards = $module->flashcards()->orderBy('id')->get();

        return view('library.module', compact('course', 'module', 'nextModule', 'prevModule', 'flashcards'));
    }

    public function toggleComplete(Request $request, Module $module)
    {
        $user = $request->user();
        if (! $user) {
            abort(401);
        }

        try {
            $exists = $user->modules()->where('modules.id', $module->id)->first();

            if ($exists) {
                $pivot = $exists->getRelation('pivot');
                $isCompleted = (bool) $pivot->getAttribute('is_completed');
                $user->modules()->updateExistingPivot($module->id, [
                    'is_completed' => ! $isCompleted,
                ]);
            } else {
                $user->modules()->attach($module->id, ['is_completed' => true]);
            }

            return back()->with('status', 'Module progress updated!');
        } catch (Throwable $exception) {
            report($exception);
            return back()->withErrors(['progress' => 'Unable to update module progress. Please try again.']);
        }
    }

    public function updatePreferences(Request $request)
    {
        $validated = $request->validate([
            'major_id' => ['nullable', 'integer', Rule::exists('majors', 'id')],
            'semester' => ['nullable', 'integer', 'between:1,8'],
        ]);

        $user = $request->user();
        if (! $user) {
            abort(401);
        }

        $user->fill([
            'major_id' => $validated['major_id'] ?? $user->major_id,
            'current_semester' => $validated['semester'] ?? $user->current_semester,
        ]);
        $user->save();

        return back()->with('status', 'Preferences updated!');
    }
}