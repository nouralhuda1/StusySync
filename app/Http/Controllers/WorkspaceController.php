<?php

namespace App\Http\Controllers;

use App\Services\FocusTimer;
use App\Services\Reminders;
use App\Services\Urgency;
use App\Services\WorkloadCalculator;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class WorkspaceController extends Controller
{
    public function show(Request $r, FocusTimer $timer, Urgency $urgency, WorkloadCalculator $calculator, Reminders $reminders)
    {
        $u = $r->user()->refresh();
        $state = $timer->run($u);
        $urgency->refresh($u);
        $weeks = $calculator->weeks($u);
        $reminders->refresh($u, $weeks);
        $page = $r->route()->getName();
        $courses = $u->courses()->orderBy('code')->get();
        $tasks = $u->tasks()->with('course')->withSum('studySessions', 'minutes')->orderByDesc('urgency')->orderBy('due')->get();
        $active = $tasks->where('status', '!=', 'Completed');
        $upcoming = $active->where('due', '>=', today()->toDateString())->sortBy('due');
        $filtered = $tasks;
        foreach (['course_id', 'type', 'status'] as $field) {
            if ($r->filled($field)) {
                $filtered = $filtered->where($field, $r->query($field));
            }
        }
        if ($r->query('sort') == 'due') {
            $filtered = $filtered->sortBy('due');
        }
        $r->validate(['date' => 'nullable|date_format:Y-m-d']);
        $day = Carbon::parse($r->query('date'));
        $weekly = $r->query('view') == 'week';
        $start = $day->copy()->startOfMonth();
        $first = ($weekly ? $day : $start)->copy()->startOfWeek(1);
        $alerts = $u->alerts()->where('delivered', true)->latest('trigger_at')->get();
        $total = $u->studySessions()->sum('minutes');

        return view('workspace', compact('u', 'state', 'weeks', 'page', 'courses', 'tasks', 'active', 'upcoming', 'filtered', 'day', 'weekly', 'start', 'first', 'alerts', 'total'));
    }

    public function timer(Request $r, FocusTimer $timer)
    {
        $data = $r->validate(['action' => 'required|in:start,pause,resume,reset,sync', 'token' => 'nullable|integer', 'task_id' => 'required_if:action,start|integer', 'mode' => 'required_if:action,start|in:Pomodoro,Custom,Deep Work', 'minutes' => 'required_if:action,start|integer|between:1,480', 'break' => 'nullable|integer|between:0,120']);

        return response()->json($timer->run($r->user(), $data['action'], $data));
    }

    public function alerts(Request $r)
    {
        $q = $r->user()->alerts()->where('delivered', true)->where('read', false);
        if ($r->isMethod('post')) {
            $q->update(['read' => true]);

            return back();
        }

        return $q->get(['id', 'message']);
    }
}
