<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Flashcard;
use App\Models\Major;
use App\Models\Module;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $cs = Major::create(['name' => 'Computer Science', 'code' => 'CS']);
        Major::create(['name' => 'Information Systems', 'code' => 'IS']);

        User::factory()->create([
            'name' => 'Student User',
            'email' => 'student@university.ac.id',
            'password' => bcrypt('password'),
            'major_id' => $cs->id,
            'current_semester' => 3,
        ]);

        $ds = Course::create([
            'major_id' => $cs->id,
            'code' => 'CS201',
            'title' => 'Data Structures',
            'sks' => 4,
            'semester' => 3,
            'icon_text' => '{}',
        ]);

        $trees = Module::create([
            'course_id' => $ds->id,
            'order_number' => 6,
            'title' => 'Trees & binary search',
            'subtitle' => 'Nodes, traversal & searching',
            'read_time_minutes' => 12,
            'key_idea' => 'In a binary search tree, values in the left subtree are smaller than the node, and values in the right subtree are larger.',
            'content_html' => '<p>Unlike arrays and linked lists, a tree is a non-linear data structure...</p>',
        ]);

        Flashcard::create([
            'module_id' => $trees->id,
            'question' => 'What makes a binary search tree different from a binary tree?',
            'answer' => 'A binary tree has at most two children per node. A binary search tree also follows an ordering rule: smaller keys are in the left subtree, and larger keys are in the right subtree.',
        ]);
    }
}