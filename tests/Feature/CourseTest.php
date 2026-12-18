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

class CourseTest extends TestCase
{
    use RefreshDatabase;

    private function major(string $code = 'CS', string $name = 'Computer Science'): Major
    {
        return Major::create(['name' => $name, 'code' => $code]);
    }

    private function user(Major $major, int $semester = 1): User
    {
        return User::factory()->create(['major_id' => $major->id, 'current_semester' => $semester]);
    }

    public function test_add_form_renders_with_the_users_major_and_semester_preselected(): void
    {
        $this->major('MM', 'Multimedia');
        $cs = $this->major();
        $user = $this->user($cs, 4);

        $this->actingAs($user)->get(route('courses.create'))
            ->assertOk()->assertSee('Add a course')
            ->assertSee('value="'.$cs->id.'" selected', false)
            ->assertSee('value="4" selected', false);
    }

    public function test_a_course_is_saved_to_the_database_and_shows_in_the_library(): void
    {
        $major = $this->major();
        $user = $this->user($major, 3); // currently looking at a different semester

        $response = $this->actingAs($user)->post(route('courses.store'), [
            'title' => 'Web Programming', 'code' => 'CS150', 'major_id' => $major->id,
            'semester' => 2, 'sks' => 3, 'icon_text' => '', 'accent_color' => 'green',
        ]);

        $course = Course::where('code', 'CS150')->firstOrFail();
        $response->assertRedirect(route('library.index', ['major_id' => $major->id, 'semester' => 2]));

        $this->assertSame('Web Programming', $course->title);
        $this->assertSame($major->id, $course->major_id);
        $this->assertSame(2, $course->semester);
        $this->assertSame(3, $course->sks);
        $this->assertSame('WP', $course->icon_text);   // auto-generated from the title
        $this->assertSame('green', $course->accent_color);

        $this->actingAs($user)->get($response->headers->get('Location'))
            ->assertOk()->assertSee('Web Programming')->assertSee('CS150')->assertSee('Delete course')->assertSee('Add module');
    }

    public function test_optional_fields_fall_back_to_defaults(): void
    {
        $major = $this->major();

        $this->actingAs($this->user($major))->post(route('courses.store'), [
            'title' => 'Algebra', 'code' => 'MA1', 'major_id' => $major->id, 'semester' => 1, 'sks' => 2,
        ])->assertRedirect();

        $course = Course::firstOrFail();
        $this->assertSame('AL', $course->icon_text);
        $this->assertSame('indigo', $course->accent_color);
    }

    public function test_validation_rejects_bad_input(): void
    {
        $major = $this->major();
        $user = $this->user($major);
        $ok = ['title' => 'X', 'code' => 'X1', 'major_id' => $major->id, 'semester' => 1, 'sks' => 2];

        $this->actingAs($user)->post(route('courses.store'), ['title' => '', 'code' => ''] + $ok)->assertSessionHasErrors(['title', 'code']);
        $this->actingAs($user)->post(route('courses.store'), ['semester' => 9] + $ok)->assertSessionHasErrors('semester');
        $this->actingAs($user)->post(route('courses.store'), ['sks' => 0] + $ok)->assertSessionHasErrors('sks');
        $this->actingAs($user)->post(route('courses.store'), ['major_id' => 999] + $ok)->assertSessionHasErrors('major_id');
        $this->actingAs($user)->post(route('courses.store'), ['accent_color' => 'pink'] + $ok)->assertSessionHasErrors('accent_color');
        $this->actingAs($user)->post(route('courses.store'), ['icon_text' => 'ABCD'] + $ok)->assertSessionHasErrors('icon_text');

        $this->assertDatabaseCount('courses', 0);
    }

    public function test_a_code_must_be_unique_within_a_major_but_may_repeat_across_majors(): void
    {
        $cs = $this->major();
        $mm = $this->major('MM', 'Multimedia');
        $user = $this->user($cs);
        $data = ['title' => 'Intro', 'code' => 'GEN101', 'semester' => 1, 'sks' => 2];

        $this->actingAs($user)->post(route('courses.store'), $data + ['major_id' => $cs->id])->assertRedirect();
        $this->actingAs($user)->post(route('courses.store'), $data + ['major_id' => $cs->id])->assertSessionHasErrors('code');
        $this->actingAs($user)->post(route('courses.store'), $data + ['major_id' => $mm->id])->assertRedirect();

        $this->assertSame(2, Course::count());
    }

    public function test_course_text_is_escaped(): void
    {
        $major = $this->major();
        $user = $this->user($major);

        $this->actingAs($user)->post(route('courses.store'), [
            'title' => '<script>alert(1)</script>', 'code' => 'X', 'major_id' => $major->id, 'semester' => 1, 'sks' => 2,
        ]);

        $this->actingAs($user)->get(route('library.index', ['major_id' => $major->id, 'semester' => 1]))
            ->assertOk()->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_deleting_a_course_removes_everything_that_belongs_to_it(): void
    {
        $major = $this->major();
        $user = $this->user($major, 2);
        $doomed = Course::create(['created_by' => $user->id, 'major_id' => $major->id, 'code' => 'A1', 'title' => 'Doomed', 'sks' => 2, 'semester' => 2]);
        $kept = Course::create(['major_id' => $major->id, 'code' => 'B1', 'title' => 'Kept', 'sks' => 2, 'semester' => 2]);

        $m1 = Module::create(['course_id' => $doomed->id, 'order_number' => 1, 'title' => 'M1', 'content_html' => '']);
        $m2 = Module::create(['course_id' => $doomed->id, 'order_number' => 2, 'title' => 'M2', 'content_html' => '']);
        $keptModule = Module::create(['course_id' => $kept->id, 'order_number' => 1, 'title' => 'K1', 'content_html' => '']);

        Flashcard::create(['module_id' => $m1->id, 'question' => 'Q', 'answer' => 'A']);
        Flashcard::create(['module_id' => $keptModule->id, 'question' => 'Q2', 'answer' => 'A2']);
        $user->modules()->attach($m1->id, ['is_completed' => true]);
        $set = StudySet::create(['user_id' => $user->id, 'title' => 'S', 'mode' => 'flashcards', 'card_limit' => 10]);
        $set->modules()->sync([$m1->id, $keptModule->id]);

        $this->actingAs($user)->delete(route('courses.destroy', $doomed))
            ->assertRedirect(route('library.index', ['major_id' => $major->id, 'semester' => 2]))
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('courses', ['id' => $doomed->id]);
        $this->assertDatabaseMissing('modules', ['course_id' => $doomed->id]);
        $this->assertDatabaseMissing('module_user', ['module_id' => $m1->id]);
        $this->assertSame(1, Flashcard::count());                                   // only the kept course's card
        $this->assertSame([$keptModule->id], $set->modules()->pluck('modules.id')->all());

        $this->assertDatabaseHas('courses', ['id' => $kept->id]);
        $this->assertDatabaseHas('modules', ['id' => $keptModule->id]);
        $this->assertDatabaseHas('users', ['id' => $user->id]);
    }

    public function test_library_offers_add_and_delete_and_an_add_link_when_empty(): void
    {
        $major = $this->major();
        $user = $this->user($major, 5);

        $this->actingAs($user)->get(route('library.index'))->assertOk()->assertSee('Add course')->assertSee('add a course');

        Course::create(['created_by' => $user->id, 'major_id' => $major->id, 'code' => 'A1', 'title' => 'Something', 'sks' => 2, 'semester' => 5]);

        $this->actingAs($user)->get(route('library.index'))->assertOk()->assertSee('Delete course');
    }

    public function test_guests_cannot_add_or_delete_courses(): void
    {
        $major = $this->major();
        $course = Course::create(['major_id' => $major->id, 'code' => 'A1', 'title' => 'T', 'sks' => 2, 'semester' => 1]);

        $this->get(route('courses.create'))->assertRedirect(route('login'));
        $this->post(route('courses.store'), [])->assertRedirect(route('login'));
        $this->delete(route('courses.destroy', $course))->assertRedirect(route('login'));
        $this->assertDatabaseCount('courses', 1);
    }
}
