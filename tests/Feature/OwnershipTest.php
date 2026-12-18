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

    private function library(): array
    {
        return ['major_id' => $this->major->id, 'semester' => 1];
    }

    /** A course with one module and one flashcard, all created by $creator (null = seeded, shared content). */
    private function content(?User $creator): array
    {
        $by = $creator?->id;
        $course = Course::create(['created_by' => $by, 'major_id' => $this->major->id, 'code' => 'CS101', 'title' => 'Zebra Basics', 'sks' => 2, 'semester' => 1]);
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

    public function test_content_created_by_a_user_is_private_to_them(): void
    {
        [$course, $module, $card] = $this->content($this->user());
        $intruder = $this->user();

        $this->actingAs($intruder)->get(route('library.index', $this->library()))->assertOk()->assertDontSee('Zebra Basics');
        $this->actingAs($intruder)->get(route('modules.show', [$course, $module]))->assertNotFound();
        $this->actingAs($intruder)->get(route('modules.edit', $module))->assertNotFound();
        $this->actingAs($intruder)->put(route('modules.update', $module), ['title' => 'Hacked'])->assertNotFound();
        $this->actingAs($intruder)->put(route('flashcards.update', $card), ['question' => 'x', 'answer' => 'y'])->assertNotFound();
        $this->actingAs($intruder)->delete(route('flashcards.destroy', $card))->assertNotFound();
        $this->actingAs($intruder)->delete(route('modules.destroy', $module))->assertNotFound();
        $this->actingAs($intruder)->delete(route('courses.destroy', $course))->assertNotFound();

        $this->assertDatabaseHas('modules', ['id' => $module->id, 'title' => 'Stacks']);
        $this->assertDatabaseHas('flashcards', ['id' => $card->id, 'question' => 'Q']);
        $this->assertDatabaseHas('courses', ['id' => $course->id]);
    }

    public function test_nobody_can_add_to_someone_elses_private_course(): void
    {
        [$course, $module] = $this->content($this->user());
        $intruder = $this->user();

        $this->actingAs($intruder)->get(route('modules.create', $course))->assertNotFound();
        $this->actingAs($intruder)->post(route('modules.store', $course), ['title' => 'Mine'])->assertNotFound();
        $this->actingAs($intruder)->post(route('modules.flashcards.store', $module), ['question' => 'x', 'answer' => 'y'])->assertNotFound();
        $this->actingAs($intruder)->post(route('modules.flashcards.bulk', $module), ['bulk' => 'x | y'])->assertNotFound();

        $this->assertDatabaseCount('modules', 1);
        $this->assertDatabaseCount('flashcards', 1);
    }

    public function test_seeded_content_is_visible_to_everyone_but_read_only(): void
    {
        [$course, $module, $card] = $this->content(null);
        $user = $this->user();

        $this->actingAs($user)->get(route('library.index', $this->library()))->assertOk()->assertSee('Zebra Basics');
        $this->actingAs($user)->get(route('modules.show', [$course, $module]))->assertOk();

        $this->actingAs($user)->put(route('modules.update', $module), ['title' => 'Hacked'])->assertForbidden();
        $this->actingAs($user)->delete(route('flashcards.destroy', $card))->assertForbidden();
        $this->actingAs($user)->delete(route('modules.destroy', $module))->assertForbidden();
        $this->actingAs($user)->delete(route('courses.destroy', $course))->assertForbidden();

        $this->assertDatabaseHas('courses', ['id' => $course->id]);
    }

    public function test_edit_and_delete_buttons_only_show_to_the_owner(): void
    {
        [$course, $module] = $this->content($owner = $this->user());

        $this->actingAs($owner)->get(route('library.index', $this->library()))->assertSee('Delete course');
        $this->actingAs($owner)->get(route('modules.show', [$course, $module]))->assertSee('Delete module')->assertSee('Edit module');

        Course::withoutGlobalScopes()->delete();
        [$shared, $sharedModule] = $this->content(null);

        $this->actingAs($owner)->get(route('library.index', $this->library()))->assertOk()->assertDontSee('Delete course');
        $this->actingAs($owner)->get(route('modules.show', [$shared, $sharedModule]))->assertOk()
            ->assertDontSee('Delete module')->assertDontSee('Edit module')->assertSee('Add module');
    }

    public function test_additions_to_shared_content_are_only_visible_to_their_author(): void
    {
        [$course, $module] = $this->content(null);
        $author = $this->user();
        $other = $this->user();

        $this->actingAs($author)->post(route('modules.store', $course), ['title' => 'Author Module'])->assertRedirect();
        $this->actingAs($author)->post(route('modules.flashcards.store', $module), ['question' => 'Author question?', 'answer' => 'Yes'])->assertRedirect();
        $this->actingAs($author)->post(route('modules.flashcards.bulk', $module), ['bulk' => 'Bulk question? | Bulk answer'])->assertRedirect();

        $added = Module::withoutGlobalScopes()->where('title', 'Author Module')->firstOrFail();
        $this->assertSame($author->id, $added->created_by);
        $this->assertSame($author->id, Flashcard::withoutGlobalScopes()->where('question', 'Author question?')->firstOrFail()->created_by);
        $this->assertSame($author->id, Flashcard::withoutGlobalScopes()->where('question', 'Bulk question?')->firstOrFail()->created_by);

        $this->actingAs($author)->get(route('modules.show', [$course, $module]))->assertOk()
            ->assertSee('Author question?')->assertSee('Bulk question?');

        $this->actingAs($other)->get(route('modules.show', [$course, $module]))->assertOk()
            ->assertDontSee('Author question?')->assertDontSee('Bulk question?');
        $this->actingAs($other)->get(route('modules.show', [$course, $added]))->assertNotFound();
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
