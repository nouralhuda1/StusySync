<?php

namespace App\Services;

class WorkloadCalculator
{
    public function weeks($user)
    {
        $rows = [];
        foreach (range(-3, 4) as $i) {
            $start = today()->startOfWeek(1)->addWeeks($i);
            $end = $start->copy()->addWeek();
            $tasks = $user->tasks()->where('due', '>=', $start->toDateString())->where('due', '<', $end->toDateString())->get();
            $planned = round($tasks->sum('effort'), 2);
            $completed = round($user->studySessions()->where('ended_at', '>=', $start)->where('ended_at', '<', $end)->sum('minutes') / 60, 2);
            $ratio = $planned / $user->capacity;
            $stress = match (true) {
                $ratio > 1 => 'Critical',$ratio >= .8 => 'High',$ratio >= .5 => 'Moderate',default => 'Low'
            };
            $bottleneck = $ratio > 1 || $tasks->count() >= 5 || $tasks->where('type', 'Exam')->count() >= 2;
            $rows[$i] = $user->workloads()->updateOrCreate(['week' => $start->toDateString()], compact('planned', 'completed', 'stress', 'bottleneck'));
        }

        return collect($rows);
    }
}
