<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Flashcard;
use App\Models\Major;
use App\Models\Module;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeding_creates_courses_with_modules_and_flashcards(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(2, Major::count());
        $this->assertSame(15, Course::count());
        $this->assertSame(8, Course::whereHas('major', fn ($q) => $q->where('code', 'CS'))->count());
        $this->assertSame(7, Course::whereHas('major', fn ($q) => $q->where('code', 'IS'))->count());

        foreach (Course::with('modules.flashcards')->get() as $course) {
            $this->assertGreaterThan(0, $course->modules->count(), $course->title.' has no modules');
            foreach ($course->modules as $module) {
                $this->assertGreaterThan(0, $module->flashcards->count(), $module->title.' has no flashcards');
                $this->assertNull($module->created_by);
            }
        }
    }

    public function test_seeding_twice_does_not_duplicate_anything(): void
    {
        $this->seed(DatabaseSeeder::class);
        $counts = [Course::count(), Module::count(), Flashcard::count()];

        $this->seed(DatabaseSeeder::class);

        $this->assertSame($counts, [Course::count(), Module::count(), Flashcard::count()]);
    }

    public function test_old_placeholder_courses_are_removed(): void
    {
        $major = Major::create(['name' => 'Computer Science', 'code' => 'CS']);
        $old = Course::create(['major_id' => $major->id, 'code' => 'COURSE1', 'title' => 'Course 1', 'sks' => 3, 'semester' => 1]);

        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseMissing('courses', ['id' => $old->id]);
    }
}
