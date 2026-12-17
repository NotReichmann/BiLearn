<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $user_id
 * @property string $title
 * @property int $card_limit
 */
class StudySet extends Model
{
    protected $fillable = ['user_id', 'title', 'mode', 'card_limit'];

    public function modules() {
        return $this->belongsToMany(Module::class);
    }

    public function getFlashcards() {
        return Flashcard::with('module.course')
            ->whereIn('module_id', $this->modules->pluck('id'))
            ->inRandomOrder()
            ->limit($this->card_limit)
            ->get();
    }
}