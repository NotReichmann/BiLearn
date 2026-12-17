<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Flashcard;
use App\Models\Major;
use App\Models\Module;
use Illuminate\Database\Seeder;


class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Major
        $majors = [];
        foreach ($this->majors() as $m) {
            $majors[$m['code']] = Major::firstOrCreate(['code' => $m['code']], ['name' => $m['name']]);
        }

        // 2. Courses -> modules -> flashcards
        foreach ($this->courses() as $c) {
            $course = Course::firstOrCreate(
                ['major_id' => $majors[$c['major']]->id, 'code' => $c['code']],
                [
                    'title' => $c['title'],
                    'sks' => $c['sks'],
                    'semester' => $c['semester'],
                    'icon_text' => $c['icon_text'],
                    'accent_color' => $c['accent_color'],
                ]
            );

            foreach ($c['modules'] as $index => $m) {
                $module = Module::firstOrCreate(
                    ['course_id' => $course->id, 'order_number' => $index + 1], // order = position in the list
                    [
                        'title' => $m['title'],
                        'subtitle' => $m['subtitle'],
                        'read_time_minutes' => $m['read_time_minutes'],
                        'key_idea' => $m['key_idea'],
                        'content_html' => $m['content_html'],
                    ]
                );

                foreach ($m['flashcards'] as [$question, $answer, $hint]) {
                    Flashcard::firstOrCreate(
                        ['module_id' => $module->id, 'question' => $question],
                        ['answer' => $answer, 'hint' => $hint]
                    );
                }
            }
        }
    }

   
    private function majors(): array
    {
        return [
            ['code' => 'CS', 'name' => 'Computer Science'],
            ['code' => 'IS', 'name' => 'Information Systems'],
        ];
    }

 
    private function courses(): array
    {
        return [
    
            [
                'major' => 'CS', 'code' => 'COURSE1', 'title' => 'Course 1',
                'sks' => 3, 'semester' => 1, 'icon_text' => 'C1', 'accent_color' => 'indigo',
                'modules' => [
                    [
                        'title' => 'Module 1', 'subtitle' => 'Short description of Module 1', 'read_time_minutes' => 5,
                        'key_idea' => 'The one thing to remember from Module 1.',
                        'content_html' => '<p>Lesson text for Module 1.</p>',
                        'flashcards' => [
                            ['Question 1 of Module 1?', 'Answer 1.', 'Hint 1'],
                            ['Question 2 of Module 1?', 'Answer 2.', null],
                        ],
                    ],
                    [
                        'title' => 'Module 2', 'subtitle' => 'Short description of Module 2', 'read_time_minutes' => 5,
                        'key_idea' => 'The one thing to remember from Module 2.',
                        'content_html' => '<p>Lesson text for Module 2.</p>',
                        'flashcards' => [
                            ['Question 1 of Module 2?', 'Answer 1.', null],
                            ['Question 2 of Module 2?', 'Answer 2.', null],
                        ],
                    ],
                ],
            ],

       
            [
                'major' => 'CS', 'code' => 'COURSE2', 'title' => 'Course 2',
                'sks' => 3, 'semester' => 1, 'icon_text' => 'C2', 'accent_color' => 'blue',
                'modules' => [
                    [
                        'title' => 'Module 1', 'subtitle' => 'Short description of Module 1', 'read_time_minutes' => 5,
                        'key_idea' => 'The one thing to remember from Module 1.',
                        'content_html' => '<p>Lesson text for Module 1.</p>',
                        'flashcards' => [
                            ['Question 1 of Module 1?', 'Answer 1.', null],
                            ['Question 2 of Module 1?', 'Answer 2.', null],
                        ],
                    ],
                    [
                        'title' => 'Module 2', 'subtitle' => 'Short description of Module 2', 'read_time_minutes' => 5,
                        'key_idea' => 'The one thing to remember from Module 2.',
                        'content_html' => '<p>Lesson text for Module 2.</p>',
                        'flashcards' => [
                            ['Question 1 of Module 2?', 'Answer 1.', null],
                            ['Question 2 of Module 2?', 'Answer 2.', null],
                        ],
                    ],
                ],
            ],

      
            [
                'major' => 'IS', 'code' => 'COURSE3', 'title' => 'Course 3',
                'sks' => 2, 'semester' => 1, 'icon_text' => 'C3', 'accent_color' => 'green',
                'modules' => [
                    [
                        'title' => 'Module 1', 'subtitle' => 'Short description of Module 1', 'read_time_minutes' => 5,
                        'key_idea' => 'The one thing to remember from Module 1.',
                        'content_html' => '<p>Lesson text for Module 1.</p>',
                        'flashcards' => [
                            ['Question 1 of Module 1?', 'Answer 1.', null],
                            ['Question 2 of Module 1?', 'Answer 2.', null],
                        ],
                    ],
                ],
            ],

            // To add a course, copy one block above, paste it here, and change the text.
        ];
    }
}
