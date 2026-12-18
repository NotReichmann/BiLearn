<?php

namespace App\Models;

use App\Models\Concerns\OwnedByUser;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use OwnedByUser;

    protected $fillable = ['created_by', 'copied_from', 'major_id', 'code', 'title', 'sks', 'semester', 'icon_text', 'accent_color'];

    public function major() {
        return $this->belongsTo(Major::class);
    }

    public function modules() {
        return $this->hasMany(Module::class)->orderBy('order_number');
    }

    public function completionPercentage($userId) {
        $total = $this->modules()->count();
        if ($total === 0) return 0;
        $completed = $this->modules()->whereHas('users', function ($q) use ($userId) {
            $q->where('user_id', $userId)->where('is_completed', true);
        })->count();
        return round(($completed / $total) * 100);
    }
}