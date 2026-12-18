<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Flashcard;
use App\Models\Major;
use App\Models\Module;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SharingTest extends TestCase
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

    /** A course with two modules and a flashcard, created by $creator (null = shared catalog). */
    private function course(?User $creator): Course
    {
        $by = $creator?->id;
        $course = Course::create(['created_by' => $by, 'major_id' => $this->major->id, 'code' => 'CS101', 'title' => 'Zebra Basics', 'sks' => 2, 'semester' => 1]);
        $m1 = Module::create(['created_by' => $by, 'course_id' => $course->id, 'order_number' => 1, 'title' => 'Stripes', 'content_html' => '<p>Lesson one</p>']);
        Module::create(['created_by' => $by, 'course_id' => $course->id, 'order_number' => 2, 'title' => 'Herds', 'content_html' => '<p>Lesson two</p>']);
        Flashcard::create(['created_by' => $by, 'module_id' => $m1->id, 'question' => 'Why stripes?', 'answer' => 'Nobody agrees.']);

        return $course;
    }

    private function token(Course $course): string
    {
        return Course::withoutGlobalScopes()->findOrFail($course->id)->share_token;
    }

    private function share(User $owner, Course $course): string
    {
        $this->actingAs($owner)->post(route('courses.share.store', $course))->assertRedirect();

        return $this->token($course);
    }

    public function test_the_owner_can_turn_sharing_on_and_off(): void
    {
        $owner = $this->user();
        $course = $this->course($owner);

        $this->actingAs($owner)->get(route('library.index', ['major_id' => $this->major->id, 'semester' => 1]))
            ->assertOk()->assertSee('Share link')->assertDontSee('Stop sharing');

        $token = $this->share($owner, $course);
        $this->assertSame(32, strlen($token));

        $this->actingAs($owner)->get(route('library.index', ['major_id' => $this->major->id, 'semester' => 1]))
            ->assertSee('Stop sharing')->assertSee(route('shared.show', $token), false);

        $this->actingAs($owner)->delete(route('courses.share.destroy', $course))->assertRedirect();
        $this->assertNull(Course::withoutGlobalScopes()->find($course->id)->share_token);
        $this->actingAs($this->user())->get(route('shared.show', $token))->assertNotFound();
    }

    public function test_only_the_owner_can_share_a_course(): void
    {
        $course = $this->course($this->user());
        $this->actingAs($this->user())->post(route('courses.share.store', $course))->assertNotFound();

        $catalog = $this->course(null);
        $this->actingAs($this->user())->post(route('courses.share.store', $catalog))->assertForbidden();

        $this->assertNull(Course::withoutGlobalScopes()->find($course->id)->share_token);
        $this->assertNull(Course::withoutGlobalScopes()->find($catalog->id)->share_token);
    }

    public function test_anyone_logged_in_can_preview_a_shared_course(): void
    {
        $owner = $this->user();
        $token = $this->share($owner, $this->course($owner));

        $this->actingAs($this->user())->get(route('shared.show', $token))
            ->assertOk()->assertSee('Zebra Basics')->assertSee('Stripes')->assertSee('Lesson two')
            ->assertSee('Why stripes?')->assertSee('Add to my library');
    }

    public function test_guests_are_sent_to_log_in_and_unknown_tokens_are_not_found(): void
    {
        $owner = $this->user();
        $token = $this->share($owner, $this->course($owner));
        auth()->logout();

        $this->get(route('shared.show', $token))->assertRedirect(route('login'));
        $this->actingAs($this->user())->get(route('shared.show', str_repeat('a', 32)))->assertNotFound();
    }

    public function test_adding_a_shared_course_makes_a_private_copy(): void
    {
        $owner = $this->user();
        $original = $this->course($owner);
        $token = $this->share($owner, $original);
        $friend = $this->user();

        $this->actingAs($friend)->post(route('shared.copy', $token))->assertRedirect();

        $copy = Course::withoutGlobalScopes()->where('created_by', $friend->id)->firstOrFail();
        $this->assertSame($original->id, $copy->copied_from);
        $this->assertSame('Zebra Basics', $copy->title);
        $this->assertNull($copy->share_token);

        $modules = Module::withoutGlobalScopes()->where('course_id', $copy->id)->orderBy('order_number')->get();
        $this->assertSame(['Stripes', 'Herds'], $modules->pluck('title')->all());
        $this->assertSame([$friend->id, $friend->id], $modules->pluck('created_by')->all());
        $this->assertSame('<p>Lesson one</p>', $modules->first()->content_html);

        $card = Flashcard::withoutGlobalScopes()->where('module_id', $modules->first()->id)->firstOrFail();
        $this->assertSame('Why stripes?', $card->question);
        $this->assertSame($friend->id, $card->created_by);

        // the original is untouched and the copy is private
        $this->assertSame(1, Course::withoutGlobalScopes()->where('created_by', $owner->id)->count());
        $this->flushSession();
        $this->actingAs($this->user())->get(route('library.index', ['major_id' => $this->major->id, 'semester' => 1]))->assertDontSee('Zebra Basics');

        // the friend can edit their own copy
        $this->actingAs($friend)->put(route('modules.update', $modules->first()), ['title' => 'Renamed'])->assertRedirect();
    }

    public function test_adding_the_same_course_twice_does_not_duplicate_it(): void
    {
        $owner = $this->user();
        $token = $this->share($owner, $this->course($owner));
        $friend = $this->user();

        $this->actingAs($friend)->post(route('shared.copy', $token))->assertRedirect();
        $this->actingAs($friend)->post(route('shared.copy', $token))->assertRedirect();

        $this->assertSame(1, Course::withoutGlobalScopes()->where('created_by', $friend->id)->count());
        $this->actingAs($friend)->get(route('shared.show', $token))->assertSee('already in your library');
    }

    public function test_the_owner_sees_no_add_button_on_their_own_link(): void
    {
        $owner = $this->user();
        $token = $this->share($owner, $this->course($owner));

        $this->actingAs($owner)->get(route('shared.show', $token))->assertOk()->assertDontSee('Add to my library');
        $this->actingAs($owner)->post(route('shared.copy', $token))->assertRedirect();

        $this->assertSame(1, Course::withoutGlobalScopes()->count());
    }

    public function test_a_stopped_link_cannot_be_used_to_copy(): void
    {
        $owner = $this->user();
        $course = $this->course($owner);
        $token = $this->share($owner, $course);
        $this->actingAs($owner)->delete(route('courses.share.destroy', $course));

        $this->actingAs($this->user())->post(route('shared.copy', $token))->assertNotFound();
        $this->assertSame(1, Course::withoutGlobalScopes()->count());
    }
}
