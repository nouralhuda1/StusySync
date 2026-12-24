<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class FocusTimer
{
    public function run(User $student, string $action = 'sync', array $input = [])
    {
        return DB::transaction(function () use ($student, $action, $input) {
            $user = User::lockForUpdate()->findOrFail($student->id);
            $t = $user->timer;
            $now = now()->getTimestampMs();
            if ($t && $t['until'] && $now >= $t['until']) {
                if (! $t['rest']) {
                    $user->studySessions()->create(['task_id' => $t['task_id'], 'mode' => $t['mode'], 'started_at' => Carbon::createFromTimestampMs($t['start'], config('app.timezone')), 'ended_at' => Carbon::createFromTimestampMs($t['until'], config('app.timezone')), 'minutes' => $t['minutes'], 'logged_at' => now()]);
                    if ($t['break'] && $now < $t['until'] + $t['break'] * 60000) {
                        $t['rest'] = true;
                        $t['minutes'] = $t['break'];
                        $t['until'] += $t['break'] * 60000;
                    } else {
                        $t = null;
                    }
                } else {
                    $t = null;
                }
                $action = 'sync';
            }
            if ($action == 'start' && ! $t) {
                $task = $user->tasks()->where('status', '!=', 'Completed')->findOrFail($input['task_id']);
                $pomo = $input['mode'] == 'Pomodoro';
                $minutes = $pomo ? $user->focus : $input['minutes'];
                $long = ($user->studySessions()->where('mode', 'Pomodoro')->whereDate('ended_at', today())->count() + 1) % 4 === 0;
                $t = ['task_id' => $task->id, 'mode' => $input['mode'], 'minutes' => $minutes, 'start' => $now, 'until' => $now + $minutes * 60000, 'rest' => false, 'break' => $pomo ? ($long ? $user->long_break : $user->short_break) : ($input['break'] ?? 0)];
            } elseif ($t && ($input['token'] ?? null) == $t['start']) {
                if ($action == 'pause' && $t['until']) {
                    $t['left'] = $t['until'] - $now;
                    $t['until'] = null;
                }
                if ($action == 'resume' && ! $t['until']) {
                    $t['until'] = $now + $t['left'];
                }
                if ($action == 'reset') {
                    $t = null;
                }
            }
            $user->timer = $t;
            if ($user->isDirty()) {
                $user->save();
            }

            return ['timer' => $t, 'now' => $now];
        }, 5);
    }
}
