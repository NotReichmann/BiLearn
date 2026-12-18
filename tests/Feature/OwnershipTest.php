<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Flashcard;
use App\Models\Major;
use App\Models\Module;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OwnershipTest extends TestCase
{
    use RefreshDatabase;

    private Major $major;

    protected function setUp(): void
    {
        parent::setUp();
        $this->major = Major::create(['name' => 'Computer Science', 'code' => 'CS']);
    }

    private function user(): User
    {
        return User::factory()->create(['major_id' => $this->major->id, 'current_semester' => 1]);
    }

    /** A course with one module and one flashcard, all created by $creator (null = seeded content). */
    private function content(?User $creator): array
    {
        $by = $creator?->id;
        $course = Course::create(['created_by' => $by, 'major_id' => $this->major->id, 'code' => 'CS101', 'title' => 'Intro', 'sks' => 2, 'semester' => 1]);
        $module = Module::create(['created_by' => $by, 'course_id' => $course->id, 'order_number' => 1, 'title' => 'Stacks', 'content_html' => '']);
        $card = Flashcard::create(['created_by' => $by, 'module_id' => $module->id, 'question' => 'Q', 'answer' => 'A']);

        return [$course, $module, $card];
    }

    public function test_the_creator_can_edit_and_delete_their_own_content(): void
    {
        $owner = $this->user();
        [$course, $module, $card] = $this->content($owner);

        $this->actingAs($owner)->get(route('modules.edit', $module))->assertOk();
        $this->actingAs($owner)->put(route('modules.update', $module), ['title' => 'Queues'])->assertRedirect();
        $this->actingAs($owner)->put(route('flashcards.update', $card), ['question' => 'Q2', 'answer' => 'A2'])->assertRedirect();
        $this->actingAs($owner)->delete(route('flashcards.destroy', $card))->assertRedirect();
        $this->actingAs($owner)->delete(route('modules.destroy', $module))->assertRedirect();
        $this->actingAs($owner)->delete(route('courses.destroy', $course))->assertRedirect();

        $this->assertDatabaseCount('courses', 0);
    }

    public function test_someone_else_cannot_change_or_delete_it(): void
    {
        [$course, $module, $card] = $this->content($this->user());
        $intruder = $this->user();

        $this->actingAs($intruder)->get(route('modules.edit', $module))->assertForbidden();
        $this->actingAs($intruder)->put(route('modules.update', $module), ['title' => 'Hacked'])->assertForbidden();
        $this->actingAs($intruder)->put(route('flashcards.update', $card), ['question' => 'x', 'answer' => 'y'])->assertForbidden();
        $this->actingAs($intruder)->delete(route('flashcards.destroy', $card))->assertForbidden();
        $this->actingAs($intruder)->delete(route('modules.destroy', $module))->assertForbidden();
        $this->actingAs($intruder)->delete(route('courses.destroy', $course))->assertForbidden();

        $this->assertSame('Stacks', $module->fresh()->title);
        $this->assertDatabaseHas('flashcards', ['id' => $card->id, 'question' => 'Q']);
        $this->assertDatabaseHas('courses', ['id' => $course->id]);
    }

    public function test_seeded_content_without_a_creator_is_read_only_for_everyone(): void
    {
        [$course, $module, $card] = $this->content(null);
        $user = $this->user();

        $this->actingAs($user)->put(route('modules.update', $module), ['title' => 'Hacked'])->assertForbidden();
        $this->actingAs($user)->delete(route('flashcards.destroy', $card))->assertForbidden();
        $this->actingAs($user)->delete(route('modules.destroy', $module))->assertForbidden();
        $this->actingAs($user)->delete(route('courses.destroy', $course))->assertForbidden();

        $this->assertDatabaseHas('courses', ['id' => $course->id]);
    }

    public function test_edit_and_delete_buttons_only_show_to_the_owner(): void
    {
        [$course, $module] = $this->content($owner = $this->user());
        $other = $this->user();

        $this->actingAs($owner)->get(route('library.index'))->assertSee('Delete course');
        $this->actingAs($owner)->get(route('modules.show', [$course, $module]))->assertSee('Delete module')->assertSee('Edit module');

        $this->actingAs($other)->get(route('library.index'))->assertOk()->assertDontSee('Delete course');
        $this->actingAs($other)->get(route('modules.show', [$course, $module]))->assertOk()
            ->assertDontSee('Delete module')->assertDontSee('Edit module')->assertSee('Add module');
    }

    public function test_anyone_can_still_add_to_other_peoples_courses_and_owns_what_they_add(): void
    {
        [$course, $module] = $this->content(null);
        $user = $this->user();

        $this->actingAs($user)->post(route('modules.store', $course), ['title' => 'Mine'])->assertRedirect();
        $this->actingAs($user)->post(route('modules.flashcards.store', $module), ['question' => 'New?', 'answer' => 'Yes'])->assertRedirect();
        $this->actingAs($user)->post(route('modules.flashcards.bulk', $module), ['bulk' => 'Bulk Q | Bulk A'])->assertRedirect();

        $this->assertSame($user->id, Module::where('title', 'Mine')->firstOrFail()->created_by);
        $this->assertSame($user->id, Flashcard::where('question', 'New?')->firstOrFail()->created_by);
        $this->assertSame($user->id, Flashcard::where('question', 'Bulk Q')->firstOrFail()->created_by);
    }

    public function test_a_course_is_owned_by_whoever_created_it(): void
    {
        $user = $this->user();

        $this->actingAs($user)->post(route('courses.store'), [
            'title' => 'Mine', 'code' => 'M1', 'major_id' => $this->major->id, 'semester' => 1, 'sks' => 2,
        ])->assertRedirect();

        $this->assertSame($user->id, Course::firstOrFail()->created_by);
    }
}
