<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $course_id
 * @property int $order_number
 * @property string $title
 * @property string|null $subtitle
 * @property string|null $key_idea
 */
class Module extends Model
{
    protected $fillable = ['course_id', 'order_number', 'title', 'subtitle', 'read_time_minutes', 'content_html', 'key_idea'];

    public function course() {
        return $this->belongsTo(Course::class);
    }

    public function flashcards() {
        return $this->hasMany(Flashcard::class);
    }

    public function users() {
        return $this->belongsToMany(User::class)->withPivot('is_completed')->withTimestamps();
    }
}