<?php

namespace App\Models;

use App\Models\Concerns\OwnedByUser;
use Illuminate\Database\Eloquent\Model;

class Flashcard extends Model
{
    use OwnedByUser;

    protected $fillable = ['created_by', 'module_id', 'question', 'answer', 'hint'];

    public function module()
    {
        return $this->belongsTo(Module::class);
    }
}
