<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Flashcard;
use App\Models\Major;
use App\Models\Module;
use App\Models\StudySet;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModuleTest extends TestCase
{
    use RefreshDatabase;

    private function course(): Course
    {
        $major = Major::create(['name' => 'Computer Science', 'code' => 'CS']);

        return Course::create(['major_id' => $major->id, 'code' => 'CS101', 'title' => 'Intro', 'sks' => 2, 'semester' => 1]);
    }

    private function module(Course $course, int $order, string $title = null): Module
    {
        return Module::create([
            'course_id' => $course->id, 'order_number' => $order, 'title' => $title ?? "Module $order", 'content_html' => '<p>x</p>',
        ]);
    }

    private function user(Course $course): User
    {
        $user = User::factory()->create(['major_id' => $course->major_id, 'current_semester' => $course->semester]);
        $this->claim($course->id, $user);

        return $user;
    }

    /** Make the user the creator of everything in the course, so they may edit and delete it. */
    private function claim(int $courseId, User $user): void
    {
        Course::withoutGlobalScopes()->whereKey($courseId)->update(['created_by' => $user->id]);
        Module::withoutGlobalScopes()->where('course_id', $courseId)->update(['created_by' => $user->id]);
        Flashcard::withoutGlobalScopes()
            ->whereIn('module_id', Module::withoutGlobalScopes()->where('course_id', $courseId)->pluck('id'))
            ->update(['created_by' => $user->id]);
    }

    public function test_add_form_renders_and_library_links_to_it(): void
    {
        $course = $this->course();
        $this->module($course, 1);
        $user = $this->user($course);

        $this->actingAs($user)->get(route('modules.create', $course))->assertOk()->assertSee('Add a module');
        $this->actingAs($user)->get(route('library.index'))->assertOk()->assertSee('Add module');
    }

    public function test_a_module_is_saved_to_the_database_after_the_last_one(): void
    {
        $course = $this->course();
        $this->module($course, 1);
        $this->module($course, 2);
        $user = $this->user($course);

        $response = $this->actingAs($user)->post(route('modules.store', $course), [
            'title' => 'HTML basics',
            'subtitle' => 'Tags and structure',
            'content' => "HTML structures a page.\n\n## Tags\n- p\n- h1",
            'key_idea' => 'Markup, not code',
        ]);

        $module = Module::where('title', 'HTML basics')->firstOrFail();
        $response->assertRedirect(route('modules.show', [$course, $module]));

        $this->assertSame(3, $module->order_number);
        $this->assertSame($course->id, $module->course_id);
        $this->assertSame('Tags and structure', $module->subtitle);
        $this->assertSame('Markup, not code', $module->key_idea);
        $this->assertSame(1, $module->read_time_minutes);
        $this->assertSame('<p>HTML structures a page.</p><h2>Tags</h2><ul><li>p</li><li>h1</li></ul>', $module->content_html);

        $this->actingAs($user)->get(route('modules.show', [$course, $module]))->assertOk()->assertSee('HTML basics');
    }

    public function test_the_first_module_of_an_empty_course_gets_number_one(): void
    {
        $course = $this->course();

        $this->actingAs($this->user($course))->post(route('modules.store', $course), ['title' => 'First'])->assertRedirect();

        $this->assertSame(1, Module::where('title', 'First')->value('order_number'));
    }

    public function test_title_is_required(): void
    {
        $course = $this->course();

        $this->actingAs($this->user($course))->post(route('modules.store', $course), ['title' => ''])->assertSessionHasErrors('title');
        $this->assertDatabaseCount('modules', 0);
    }

    public function test_typed_text_is_escaped_so_html_cannot_be_injected(): void
    {
        $course = $this->course();
        $user = $this->user($course);

        $this->actingAs($user)->post(route('modules.store', $course), ['title' => 'XSS', 'content' => '<script>alert(1)</script>']);

        $module = Module::firstOrFail();
        $this->assertStringNotContainsString('<script>', $module->content_html);
        $this->actingAs($user)->get(route('modules.show', [$course, $module]))->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_deleting_a_module_removes_it_with_its_flashcards_and_progress_and_renumbers_the_rest(): void
    {
        $course = $this->course();
        $a = $this->module($course, 1, 'A');
        $b = $this->module($course, 2, 'B');
        $c = $this->module($course, 3, 'C');
        $user = $this->user($course);

        Flashcard::create(['module_id' => $b->id, 'question' => 'Q', 'answer' => 'A']);
        $user->modules()->attach($b->id, ['is_completed' => true]);
        $set = StudySet::create(['user_id' => $user->id, 'title' => 'S', 'mode' => 'flashcards', 'card_limit' => 10]);
        $set->modules()->sync([$b->id, $c->id]);

        $this->actingAs($user)->delete(route('modules.destroy', $b))->assertRedirect(route('modules.show', [$course, $a]));

        $this->assertDatabaseMissing('modules', ['id' => $b->id]);
        $this->assertDatabaseCount('flashcards', 0);
        $this->assertDatabaseMissing('module_user', ['module_id' => $b->id]);
        $this->assertSame([$c->id], $set->modules()->pluck('modules.id')->all());

        $this->assertSame(1, $a->fresh()->order_number);
        $this->assertSame(2, $c->fresh()->order_number);
    }

    public function test_deleting_the_last_module_returns_to_the_library(): void
    {
        $course = $this->course();
        $only = $this->module($course, 1);

        $this->actingAs($this->user($course))->delete(route('modules.destroy', $only))->assertRedirect(route('library.index'));

        $this->assertDatabaseCount('modules', 0);
        $this->assertDatabaseCount('courses', 1);
    }

    public function test_module_page_shows_delete_and_add_buttons(): void
    {
        $course = $this->course();
        $module = $this->module($course, 1);

        $this->actingAs($this->user($course))->get(route('modules.show', [$course, $module]))
            ->assertOk()->assertSee('Delete module')->assertSee('Add module');
    }

    public function test_guests_cannot_add_or_delete_modules(): void
    {
        $course = $this->course();
        $module = $this->module($course, 1);

        $this->get(route('modules.create', $course))->assertRedirect(route('login'));
        $this->post(route('modules.store', $course), ['title' => 'x'])->assertRedirect(route('login'));
        $this->delete(route('modules.destroy', $module))->assertRedirect(route('login'));
        $this->assertDatabaseCount('modules', 1);
    }
}
