<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Flashcard;
use App\Models\Major;
use App\Models\Module;
use App\Models\User;
use App\Support\LessonText;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModuleEditTest extends TestCase
{
    use RefreshDatabase;

    private function module(string $html = '<p>Old text</p>'): Module
    {
        $major = Major::create(['name' => 'Computer Science', 'code' => 'CS']);
        $course = Course::create(['major_id' => $major->id, 'code' => 'CS101', 'title' => 'Intro', 'sks' => 2, 'semester' => 1]);

        return Module::create([
            'course_id' => $course->id, 'order_number' => 1, 'title' => 'Stacks', 'subtitle' => 'LIFO',
            'key_idea' => 'Last in, first out', 'read_time_minutes' => 7, 'content_html' => $html,
        ]);
    }

    private function user(Module $module): User
    {
        $user = User::factory()->create(['major_id' => $module->course->major_id, 'current_semester' => 1]);
        $this->claim($module->course_id, $user);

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

    /* ----------------------------- module editing ----------------------------- */

    public function test_edit_form_is_prefilled_with_the_modules_current_values(): void
    {
        $module = $this->module('<p>First paragraph.</p><h2>Heading</h2><ul><li>one</li><li>two</li></ul>');

        $this->actingAs($this->user($module))->get(route('modules.edit', $module))
            ->assertOk()->assertSee('Edit module')
            ->assertSee('value="Stacks"', false)->assertSee('value="LIFO"', false)->assertSee('value="7"', false)
            ->assertSee('Last in, first out')
            ->assertSee("First paragraph.\n\n## Heading\n\n- one\n- two", false);
    }

    public function test_changes_are_saved_to_the_database(): void
    {
        $module = $this->module();

        $this->actingAs($this->user($module))->put(route('modules.update', $module), [
            'title' => 'Queues', 'subtitle' => 'FIFO', 'key_idea' => 'First in, first out', 'read_time_minutes' => 4,
            'content' => "New intro.\n\n## Operations\n- enqueue\n- dequeue",
        ])->assertRedirect(route('modules.show', [$module->course_id, $module]));

        $module->refresh();
        $this->assertSame('Queues', $module->title);
        $this->assertSame('FIFO', $module->subtitle);
        $this->assertSame('First in, first out', $module->key_idea);
        $this->assertSame(4, $module->read_time_minutes);
        $this->assertSame('<p>New intro.</p><h2>Operations</h2><ul><li>enqueue</li><li>dequeue</li></ul>', $module->content_html);
        $this->assertSame(1, $module->order_number);
        $this->assertSame(1, Module::count());
    }

    public function test_title_is_required_when_editing(): void
    {
        $module = $this->module();

        $this->actingAs($this->user($module))->put(route('modules.update', $module), ['title' => '', 'content' => 'x'])
            ->assertSessionHasErrors('title');
        $this->assertSame('Stacks', $module->fresh()->title);
    }

    public function test_edited_text_is_escaped(): void
    {
        $module = $this->module();
        $user = $this->user($module);

        $this->actingAs($user)->put(route('modules.update', $module), ['title' => 'T', 'content' => '<script>alert(1)</script>']);

        $this->assertStringNotContainsString('<script>', $module->fresh()->content_html);
        $this->actingAs($user)->get(route('modules.show', [$module->course_id, $module]))->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_editing_only_the_title_keeps_rich_formatting_of_an_existing_lesson(): void
    {
        $rich = '<h2>Intro</h2><p>Use <strong>push</strong> and <code>pop</code>.</p><pre><code>stack.push(1)</code></pre>';
        $module = $this->module($rich);
        $user = $this->user($module);

        // The form shows the plain text version of the lesson; submit it unchanged
        $text = LessonText::fromHtml($rich);
        $this->actingAs($user)->get(route('modules.edit', $module))->assertOk()->assertSee('extra formatting');
        $this->actingAs($user)->put(route('modules.update', $module), ['title' => 'Renamed', 'content' => str_replace("\n", "\r\n", $text)]);

        $this->assertSame('Renamed', $module->fresh()->title);
        $this->assertSame($rich, $module->fresh()->content_html);
    }

    public function test_changing_the_text_of_a_rich_lesson_rewrites_it_with_simple_formatting(): void
    {
        $module = $this->module('<p>Use <strong>push</strong>.</p>');

        $this->actingAs($this->user($module))->put(route('modules.update', $module), ['title' => 'T', 'content' => 'Use push and pop.']);

        $this->assertSame('<p>Use push and pop.</p>', $module->fresh()->content_html);
    }

    public function test_text_html_round_trip_is_lossless_for_simple_lessons(): void
    {
        $text = "Line one\nline two\n\n## Heading\n\n- a\n- b\n\nLast paragraph with <b>tags</b> & symbols";

        $this->assertSame($text, LessonText::fromHtml(LessonText::toHtml($text)));
    }

    public function test_module_page_has_an_edit_link_and_guests_cannot_edit(): void
    {
        $module = $this->module();

        $this->actingAs($this->user($module))->get(route('modules.show', [$module->course_id, $module]))->assertOk()->assertSee('Edit module');

        auth()->logout();
        $this->get(route('modules.edit', $module))->assertRedirect(route('login'));
        $this->put(route('modules.update', $module), ['title' => 'Hack'])->assertRedirect(route('login'));
        $this->assertSame('Stacks', $module->fresh()->title);
    }

    /* ------------------------------- flashcards ------------------------------- */

    public function test_a_flashcard_can_be_added_to_a_module(): void
    {
        $module = $this->module();
        $user = $this->user($module);

        $this->actingAs($user)->post(route('modules.flashcards.store', $module), [
            'question' => 'What is LIFO?', 'answer' => 'Last In, First Out', 'hint' => 'Stacks',
        ])->assertRedirect(route('modules.show', [$module->course_id, $module]).'#flashcards');

        $this->assertDatabaseHas('flashcards', ['module_id' => $module->id, 'question' => 'What is LIFO?', 'answer' => 'Last In, First Out', 'hint' => 'Stacks']);

        $this->actingAs($user)->get(route('modules.show', [$module->course_id, $module]))
            ->assertOk()->assertSee('What is LIFO?')->assertSee('1 card');
    }

    public function test_question_and_answer_are_required_and_hint_is_optional(): void
    {
        $module = $this->module();
        $user = $this->user($module);

        $this->actingAs($user)->post(route('modules.flashcards.store', $module), ['question' => '', 'answer' => ''])
            ->assertSessionHasErrors(['question', 'answer']);
        $this->assertDatabaseCount('flashcards', 0);

        $this->actingAs($user)->post(route('modules.flashcards.store', $module), ['question' => 'Q', 'answer' => 'A'])->assertRedirect();
        $this->assertNull(Flashcard::first()->hint);
    }

    public function test_several_flashcards_can_be_pasted_at_once(): void
    {
        $module = $this->module();
        Flashcard::create(['module_id' => $module->id, 'question' => 'Existing?', 'answer' => 'Yes']);

        $bulk = "What is LIFO? | Last In, First Out | Stacks\n"
            ."What is FIFO? | First In, First Out\n"
            ."no separator on this line\n"
            ."existing? | duplicate of an existing question\n";

        $this->actingAs($this->user($module))->post(route('modules.flashcards.bulk', $module), ['bulk' => $bulk])
            ->assertSessionHas('status');

        $this->assertSame(3, $module->flashcards()->count());
        $this->assertDatabaseHas('flashcards', ['question' => 'What is FIFO?', 'hint' => null]);
        $this->assertDatabaseHas('flashcards', ['question' => 'What is LIFO?', 'hint' => 'Stacks']);
    }

    public function test_pasting_nothing_usable_adds_nothing_and_explains_why(): void
    {
        $module = $this->module();

        $this->actingAs($this->user($module))->post(route('modules.flashcards.bulk', $module), ['bulk' => "just text\nmore text"])
            ->assertSessionHasErrors('bulk');
        $this->assertDatabaseCount('flashcards', 0);
    }

    public function test_a_flashcard_can_be_edited(): void
    {
        $module = $this->module();
        $card = Flashcard::create(['module_id' => $module->id, 'question' => 'Old Q', 'answer' => 'Old A', 'hint' => 'old hint']);

        $this->actingAs($this->user($module))->put(route('flashcards.update', $card), ['question' => 'New Q', 'answer' => 'New A', 'hint' => ''])
            ->assertRedirect(route('modules.show', [$module->course_id, $module]).'#flashcards');

        $card->refresh();
        $this->assertSame('New Q', $card->question);
        $this->assertSame('New A', $card->answer);
        $this->assertNull($card->hint);
        $this->assertSame($module->id, $card->module_id);

        $this->actingAs($this->user($module))->put(route('flashcards.update', $card), ['question' => '', 'answer' => 'x'])
            ->assertSessionHasErrors('question');
        $this->assertSame('New Q', $card->fresh()->question);
    }

    public function test_a_flashcard_can_be_deleted(): void
    {
        $module = $this->module();
        $card = Flashcard::create(['module_id' => $module->id, 'question' => 'Q', 'answer' => 'A']);
        $other = Flashcard::create(['module_id' => $module->id, 'question' => 'Q2', 'answer' => 'A2']);

        $this->actingAs($this->user($module))->delete(route('flashcards.destroy', $card))->assertRedirect();

        $this->assertDatabaseMissing('flashcards', ['id' => $card->id]);
        $this->assertDatabaseHas('flashcards', ['id' => $other->id]);
    }

    public function test_flashcard_text_is_escaped_on_the_module_page(): void
    {
        $module = $this->module();
        Flashcard::create(['module_id' => $module->id, 'question' => '<script>alert(1)</script>', 'answer' => 'A']);

        $this->actingAs($this->user($module))->get(route('modules.show', [$module->course_id, $module]))
            ->assertOk()->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_cards_added_here_show_up_in_a_study_session(): void
    {
        $module = $this->module();
        $user = $this->user($module);
        $this->actingAs($user)->post(route('modules.flashcards.store', $module), ['question' => 'Study me?', 'answer' => 'Yes']);

        $this->actingAs($user)->post(route('flashcards.store'), [
            'title' => 'Mine', 'mode' => 'flashcards', 'card_limit' => 10, 'module_ids' => [$module->id],
        ])->assertRedirect();

        $this->actingAs($user)->get(route('flashcards.study', \App\Models\StudySet::firstOrFail()))->assertOk()->assertSee('Study me?');
    }

    public function test_guests_cannot_change_flashcards(): void
    {
        $module = $this->module();
        $card = Flashcard::create(['module_id' => $module->id, 'question' => 'Q', 'answer' => 'A']);

        $this->post(route('modules.flashcards.store', $module), ['question' => 'x', 'answer' => 'y'])->assertRedirect(route('login'));
        $this->put(route('flashcards.update', $card), ['question' => 'x', 'answer' => 'y'])->assertRedirect(route('login'));
        $this->delete(route('flashcards.destroy', $card))->assertRedirect(route('login'));
        $this->assertSame('Q', $card->fresh()->question);
    }
}
