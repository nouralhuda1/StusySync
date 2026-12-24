<?php

namespace App\Http\Controllers;

use App\Http\Requests\AcademicRequest;
use App\Services\FocusTimer;
use App\Services\Urgency;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class AcademicController extends Controller
{
    public function save(AcademicRequest $r, Urgency $urgency, ?int $id = null)
    {
        $tasks = $r->routeIs('tasks.save');
        $query = $tasks ? $r->user()->tasks() : $r->user()->courses();
        $item = $id === null ? $query->make() : $query->findOrFail($id);
        $item->fill($r->validated());
        if ($tasks) {
            $item->progress = match ($item->status) {
                'Completed' => 100,'Pending' => 0,default => min(99, $item->progress)
            };
            if ($item->revision) {
                $item->revision = Carbon::parse($item->revision)->toDateTimeString();
            }
            $item->urgency = $urgency->score($item);
        }
        $item->save();

        return back()->with('success', $tasks ? 'Task saved' : 'Course saved');
    }

    public function delete(Request $r, int $id)
    {
        app(FocusTimer::class)->run($r->user());
        \DB::transaction(function () use ($r, $id) {
            $u = $r->user()->newQuery()->lockForUpdate()->findOrFail($r->user()->id);
            ($r->routeIs('tasks.delete') ? $u->tasks() : $u->courses())->findOrFail($id)->delete();
            if ($u->timer && ! $u->tasks()->whereKey($u->timer['task_id'])->exists()) {
                $u->timer = null;
                $u->save();
            }
        });

        return back()->with('success', 'Deleted');
    }
}
