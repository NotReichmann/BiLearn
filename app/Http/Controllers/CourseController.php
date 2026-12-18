<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Major;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    /** Accent colors a course can use (see $accents in library/index.blade.php). */
    public const ACCENTS = ['indigo', 'blue', 'orange', 'green', 'purple', 'amber'];

    public function create(Request $request)
    {
        $majors = Major::orderBy('name')->get();
        $user = $request->user();

        $major = $request->integer('major_id') ?: ($user->major_id ?? $majors->first()?->id);
        $semester = max(1, min(8, $request->integer('semester') ?: ($user->current_semester ?? 1)));

        return view('courses.form', [
            'majors' => $majors,
            'accents' => self::ACCENTS,
            'defaultMajor' => $major,
            'defaultSemester' => $semester,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'code' => [
                'required', 'string', 'max:20',
                // the same code may exist in different majors, but not twice in one major
                Rule::unique('courses', 'code')
                    ->where('major_id', $request->input('major_id'))
                    ->where(fn ($q) => $q->whereNull('created_by')->orWhere('created_by', $request->user()->id)),
            ],
            'major_id' => ['required', 'integer', Rule::exists('majors', 'id')],
            'semester' => ['required', 'integer', 'between:1,8'],
            'sks' => ['required', 'integer', 'between:1,10'],
            'icon_text' => ['nullable', 'string', 'max:3'],
            'accent_color' => ['nullable', Rule::in(self::ACCENTS)],
        ], [
            'code.unique' => 'This major already has a course with that code.',
        ]);

        $title = trim($data['title']);

        $course = Course::create([
            'created_by' => $request->user()->id,
            'major_id' => $data['major_id'],
            'code' => trim($data['code']),
            'title' => $title,
            'semester' => $data['semester'],
            'sks' => $data['sks'],
            'icon_text' => filled($data['icon_text'] ?? null) ? trim($data['icon_text']) : $this->initials($title),
            'accent_color' => $data['accent_color'] ?? 'indigo',
        ]);

        return redirect()
            ->route('library.index', ['major_id' => $course->major_id, 'semester' => $course->semester])
            ->with('status', '"'.$course->title.'" added. Use Add module on its card to start filling it.');
    }

    public function destroy(Course $course)
    {
        abort_unless($course->isOwnedBy(auth()->id()), 403);

        $title = $course->title;
        $course->delete();

        return redirect()
            ->route('library.index', ['major_id' => $course->major_id, 'semester' => $course->semester])
            ->with('status', '"'.$title.'" deleted.');
    }

    /** "Data Structures" -> "DS", "Algebra" -> "AL" */
    private function initials(string $title): string
    {
        $words = preg_split('/[^\p{L}\p{N}]+/u', $title, -1, PREG_SPLIT_NO_EMPTY);

        $initials = count($words) > 1
            ? mb_substr($words[0], 0, 1).mb_substr($words[1], 0, 1)
            : mb_substr($words[0] ?? '', 0, 2);

        return mb_strtoupper($initials) ?: '{}';
    }
}
