<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // 1. Majors (e.g., Computer Science, Information Systems)
        Schema::create('majors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->timestamps();
        });

        // Add major_id and current_semester to users table
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('major_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedTinyInteger('current_semester')->default(3);
        });

        // 2. Courses (Includes SKS credits and Semester)
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('major_id')->constrained()->cascadeOnDelete();
            $table->string('code'); // e.g., CS201
            $table->string('title'); // e.g., Data Structures
            $table->unsignedTinyInteger('sks'); // e.g., 4 SKS
            $table->unsignedTinyInteger('semester'); // e.g., 3
            $table->string('icon_text')->default('{}');
            $table->string('accent_color')->default('indigo');
            $table->timestamps();
        });

        // 3. Learning Modules (Sections inside each course)
        Schema::create('modules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('order_number'); // e.g., 06
            $table->string('title'); // e.g., Trees & binary search
            $table->string('subtitle')->nullable();
            $table->unsignedSmallInteger('read_time_minutes')->default(10);
            $table->longText('content_html'); // Full formatted module lesson
            $table->text('key_idea')->nullable(); // Highlighted "THE KEY IDEA" box
            $table->timestamps();
        });

        // 4. User Module Progress
        Schema::create('module_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('module_id')->constrained()->cascadeOnDelete();
            $table->boolean('is_completed')->default(false);
            $table->timestamps();
        });

        // 5. Flashcards (Tied to specific Modules)
        Schema::create('flashcards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('module_id')->constrained()->cascadeOnDelete();
            $table->text('question');
            $table->text('answer');
            $table->string('hint')->nullable();
            $table->timestamps();
        });

        // 6. Custom Study Sets (User-created sets from >=1 modules/courses)
        Schema::create('study_sets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title'); // e.g., Midterm · Trees & algorithms
            $table->enum('mode', ['flashcards', 'quiz'])->default('flashcards');
            $table->unsignedInteger('card_limit')->default(24);
            $table->timestamps();
        });

        // Pivot: Study Set <-> Modules (Multi-section, multi-course selection)
        Schema::create('module_study_set', function (Blueprint $table) {
            $table->id();
            $table->foreignId('study_set_id')->constrained()->cascadeOnDelete();
            $table->foreignId('module_id')->constrained()->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('module_study_set');
        Schema::dropIfExists('study_sets');
        Schema::dropIfExists('flashcards');
        Schema::dropIfExists('module_user');
        Schema::dropIfExists('modules');
        Schema::dropIfExists('courses');
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['major_id']);
            $table->dropColumn(['major_id', 'current_semester']);
        });
        Schema::dropIfExists('majors');
    }
};