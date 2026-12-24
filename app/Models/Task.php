<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $guarded = ['id', 'user_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function studySessions()
    {
        return $this->hasMany(StudySession::class);
    }

    public function alerts()
    {
        return $this->hasMany(Alert::class);
    }

    public function priority()
    {
        return match (true) {
            $this->status == 'Completed' => 'Completed',$this->urgency >= 75 => 'Critical',$this->urgency >= 40 => 'Upcoming',default => 'On Track'
        };
    }
}
