<?php

namespace App\Services;

use Illuminate\Support\Carbon;

class Reminders
{
    public function refresh($user, $weeks)
    {
        $keys = [];
        if ($user->alerts_enabled) {
            foreach ($user->tasks()->where('status', '!=', 'Completed')->get() as $task) {
                $due = Carbon::parse($task->due)->endOfDay();
                if ($due->isPast()) {
                    continue;
                }
                $times = ['Deadline' => $due->subHours($user->lead)->toDateTimeString()];
                if ($task->revision) {
                    $times['Revision Session'] = $task->revision;
                }
                foreach ($times as $type => $time) {
                    $key = $keys[] = "$type-$task->id-$time";
                    $user->alerts()->updateOrCreate(['key' => $key], ['task_id' => $task->id, 'trigger_at' => $time, 'type' => $type, 'message' => "$type · $task->title · due $task->due"]);
                }
            }
            foreach ($weeks as $i => $row) {
                if ($i >= 0 && ($row->bottleneck || $row->stress === 'High')) {
                    $key = $keys[] = "week-$row->week";
                    $user->alerts()->updateOrCreate(['key' => $key], ['type' => 'Bottleneck Warning', 'trigger_at' => Carbon::parse($row->week)->subWeek(), 'message' => "Heavy workload · week of $row->week"]);
                }
            }
        }
        $user->alerts()->where('delivered', false)->whereNotIn('key', $keys)->delete();
        $user->alerts()->where('delivered', false)->where('trigger_at', '<=', now())->update(['delivered' => true]);
    }
}
