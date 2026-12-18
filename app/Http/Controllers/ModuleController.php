<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Module;
use App\Support\LessonText;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ModuleController extends Controller
{
    public function create(Course $course)
    {
        return view('modules.form', ['course' => $course, 'module' => null]);
    }

    public function store(Request $request, Course $course)
    {
        $data = $this->validated($request);
        $content = LessonText::normalize($data['content'] ?? '');

        $module = Module::create($this->fields($data, $content) + [
            'created_by' => $request->user()->id,
            'course_id' => $course->id,
            'order_number' => (int) $course->modules()->max('order_number') + 1,
            'content_html' => LessonText::toHtml($content),
        ]);

        return redirect()->route('modules.show', [$course, $module])
            ->with('status', 'Module added. Add some flashcards to it below.');
    }

    public function edit(Module $module)
    {
        abort_unless($module->isOwnedBy(auth()->id()), 403);

        return view('modules.form', ['course' => $module->course, 'module' => $module]);
    }

    public function update(Request $request, Module $module)
    {
        abort_unless($module->isOwnedBy($request->user()->id), 403);

        $data = $this->validated($request);
        $content = LessonText::normalize($data['content'] ?? '');

        $changes = $this->fields($data, $content);

        
        if ($content !== LessonText::fromHtml($module->content_html)) {
            $changes['content_html'] = LessonText::toHtml($content);
        }

        $module->update($changes);

        return redirect()->route('modules.show', [$module->course_id, $module])->with('status', 'Module updated.');
    }

    public function destroy(Module $module)
    {
        abort_unless($module->isOwnedBy(auth()->id()), 403);

        $course = $module->course;

        DB::transaction(function () use ($module, $course) {
            $module->delete();

            Module::where('course_id', $course->id)
                ->where('order_number', '>', $module->order_number)
                ->decrement('order_number');
        });

        $next = $course->modules()->first();

        return ($next
            ? redirect()->route('modules.show', [$course, $next])
            : redirect()->route('library.index'))
            ->with('status', 'Module deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'content' => ['nullable', 'string', 'max:30000'],
            'key_idea' => ['nullable', 'string', 'max:500'],
            'read_time_minutes' => ['nullable', 'integer', 'between:1,180'],
        ]);
    }

    private function fields(array $data, string $content): array
    {
        return [
            'title' => trim($data['title']),
            'subtitle' => filled($data['subtitle'] ?? null) ? trim($data['subtitle']) : null,
            'key_idea' => filled($data['key_idea'] ?? null) ? trim($data['key_idea']) : null,
            'read_time_minutes' => $data['read_time_minutes'] ?? max(1, (int) ceil(str_word_count($content) / 200)),
        ];
    }
}
