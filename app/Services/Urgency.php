<?php

namespace App\Services;

use App\Models\Task;

class Urgency
{
    public function score(Task $task): int
    {
        if ($task->status === 'Completed') {
            return 0;
        }
        $days = today()->diffInDays($task->due, false);
        $remaining = $task->effort * (100 - $task->progress) / 100;

        return $days < 0 ? 100 : min(99, round(max(0, 80 - 8 * $days) + min(35, 4 * $remaining) + ($task->status === 'Pending' ? 5 : 0)));
    }

    public function refresh($user)
    {
        foreach ($user->tasks()->where('status', '!=', 'Completed')->get() as $task) {
            $task->urgency = $this->score($task);
            if ($task->isDirty()) {
                $task->save();
            }
        }
    }
}
