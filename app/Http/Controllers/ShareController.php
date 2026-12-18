<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Flashcard;
use App\Models\Module;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ShareController extends Controller
{
    public function enable(Course $course): RedirectResponse
    {
        abort_unless($course->isOwnedBy(auth()->id()), 403);

        if (! $course->share_token) {
            $course->forceFill(['share_token' => Str::random(32)])->save();
        }

        return back()->with('status', 'Sharing is on. Copy the link shown under the course.');
    }

    public function disable(Course $course): RedirectResponse
    {
        abort_unless($course->isOwnedBy(auth()->id()), 403);

        $course->forceFill(['share_token' => null])->save();

        return back()->with('status', 'Sharing stopped. The old link no longer works.');
    }

    public function show(string $token)
    {
        $course = $this->findShared($token);
        $userId = auth()->id();

        $modules = Module::withoutGlobalScopes()
            ->where('course_id', $course->id)
            ->orderBy('order_number')
            ->with(['flashcards' => fn ($q) => $q->withoutGlobalScopes()->orderBy('id')])
            ->get();

        return view('shared.show', [
            'course' => $course->load('major'),
            'modules' => $modules,
            'token' => $token,
            'owner' => User::find($course->created_by),
            'isOwner' => $course->isOwnedBy($userId),
            'alreadyCopied' => Course::where('copied_from', $course->id)->where('created_by', $userId)->exists(),
        ]);
    }

    public function copy(Request $request, string $token): RedirectResponse
    {
        $source = $this->findShared($token);
        $user = $request->user();

        if ($source->isOwnedBy($user->id)) {
            return redirect()->route('shared.show', $token)->with('status', 'This is your own course.');
        }

        $existing = Course::where('copied_from', $source->id)->where('created_by', $user->id)->first();
        if ($existing) {
            return $this->toLibrary($existing, '"'.$existing->title.'" is already in your library.');
        }

        $copy = DB::transaction(function () use ($source, $user) {
            $copy = Course::create([
                'created_by' => $user->id,
                'copied_from' => $source->id,
                'major_id' => $source->major_id,
                'code' => $source->code,
                'title' => $source->title,
                'sks' => $source->sks,
                'semester' => $source->semester,
                'icon_text' => $source->icon_text,
                'accent_color' => $source->accent_color,
            ]);

            $modules = Module::withoutGlobalScopes()
                ->where('course_id', $source->id)
                ->orderBy('order_number')
                ->with(['flashcards' => fn ($q) => $q->withoutGlobalScopes()->orderBy('id')])
                ->get();

            foreach ($modules as $module) {
                $newModule = Module::create([
                    'created_by' => $user->id,
                    'course_id' => $copy->id,
                    'order_number' => $module->order_number,
                    'title' => $module->title,
                    'subtitle' => $module->subtitle,
                    'read_time_minutes' => $module->read_time_minutes,
                    'content_html' => $module->content_html,
                    'key_idea' => $module->key_idea,
                ]);

                foreach ($module->flashcards as $card) {
                    Flashcard::create([
                        'created_by' => $user->id,
                        'module_id' => $newModule->id,
                        'question' => $card->question,
                        'answer' => $card->answer,
                        'hint' => $card->hint,
                    ]);
                }
            }

            return $copy;
        });

        return $this->toLibrary($copy, '"'.$copy->title.'" was added to your library. It is your own copy now.');
    }

    /** A share token lets anyone who is logged in read the course, even though it is private. */
    private function findShared(string $token): Course
    {
        return Course::withoutGlobalScopes()->where('share_token', $token)->firstOrFail();
    }

    private function toLibrary(Course $course, string $message): RedirectResponse
    {
        return redirect()
            ->route('library.index', ['major_id' => $course->major_id, 'semester' => $course->semester])
            ->with('status', $message);
    }
}
