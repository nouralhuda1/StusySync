<div class="between intro">
    <h2>{{ $page == 'matrix' ? 'All tasks' : ($weekly ? $first->format('M j') . ' – ' . $first->copy()->addDays(6)->format('M j, Y') : $start->format('F Y')) }}
    </h2><button class="primary" data-task=""><i data-lucide="plus"></i>Add task</button>
</div>
<section class="card">
    <form class="filters">
        @if ($page == 'calendar')
            <input type="hidden" name="date" value="{{ $day->toDateString() }}">
            @foreach ([-1, 1] as $dir)
                <a class="outline"
                    href="{{ request()->fullUrlWithQuery(['date' => ($weekly ? $day->copy()->addWeeks($dir) : $start->copy()->addMonths($dir))->toDateString()]) }}"><i
                        data-lucide="chevron-{{ $dir < 0 ? 'left' : 'right' }}"></i></a>
            @endforeach
            <a href="{{ request()->fullUrlWithQuery(['date' => today()->toDateString()]) }}">Today</a>
            <select name="view" aria-label="View">
                <option value="month">Month</option>
                <option value="week" @selected($weekly)>Week</option>
            </select>
        @else
            <select name="sort" aria-label="Order">
                <option value="urgency">Highest urgency</option>
                <option value="due" @selected(request('sort') == 'due')>Earliest due</option>
            </select>
        @endif
        @foreach (['course_id' => $courses->pluck('code', 'id'), 'type' => array_combine($types, $types), 'status' => array_combine($statuses, $statuses)] as $field => $options)
            <select name="{{ $field }}">
                <option value="">All {{ ['course_id' => 'courses', 'type' => 'types', 'status' => 'statuses'][$field] }}
                </option>
                @foreach ($options as $v => $label)
                    <option value="{{ $v }}" @selected(request($field) == $v)>{{ $label }}</option>
                @endforeach
            </select>
        @endforeach
    </form>
    @if ($page == 'matrix')
        @include('list', ['items' => $filtered])
        <details>
            <summary>How is urgency scored?</summary>
            <p>Start with 80 minus 8 per day until due (minimum 0). Add 4 per remaining effort hour (up to 35) and 5 for
                pending work. Rounded scores cap at 99. Overdue scores 100 and completed scores 0. Critical starts at 75
                and Upcoming at 40.</p>
        </details>
    @else
        <div class="scroll">
            <div class="calendar">
                @foreach (['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'] as $d)
                    <small>{{ $d }}</small>
                @endforeach
                @for ($i = 0; $i < ($weekly ? 7 : 42); $i++)
                    @php($date = $first->copy()->addDays($i))
                    <div class="{{ $date->isToday() ? 'today' : (!$weekly && $date->month != $start->month ? 'muted' : '') }}">
                        <button data-task="" data-date="{{ $date->toDateString() }}">{{ $date->day }} ＋</button>
                        @foreach ($filtered->where('due', $date->toDateString()) as $t)
                            <button class="event" data-task="{{ $t->id }}"
                                style="--tag:{{ $t->course->color }}">{{ $t->status == 'Completed' ? '✓ ' : '' }}{{ $t->course->code }}
                                · {{ $t->title }}</button>
                        @endforeach
                    </div>
                @endfor
            </div>
        </div>
    @endif
</section>
