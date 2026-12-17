<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Flashcard extends Model
{
    protected $fillable = ['module_id', 'question', 'answer', 'hint'];

    public function module()
    {
        return $this->belongsTo(Module::class);
    }
}
