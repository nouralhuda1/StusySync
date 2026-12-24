@php
    $nav = [
        'dashboard' => ['Dashboard', 'layout-dashboard'],
        'calendar' => ['Deadline Calendar', 'calendar-days'],
        'matrix' => ['Task Matrix', 'list-checks'],
        'timer' => ['Study Timer', 'timer'],
        'analytics' => ['Workload Analytics', 'chart-no-axes-column'],
        'courses' => ['Courses', 'book-open'],
        'settings' => ['Settings', 'settings'],
    ];
    $types = ['Assignment', 'Quiz', 'Milestone', 'Exam'];
    $statuses = ['Pending', 'In Progress', 'Completed'];
    $week = $weeks[0];
    $unread = $alerts->where('read', false)->count();
@endphp
<x-shell :title="$nav[$page][0]">
    <aside><x-brand /><small>WORKSPACE</small>
        @foreach ($nav as $key => [$name, $icon])
            @if ($key == 'settings')
                <div class="push"></div><small>ACCOUNT</small>
            @endif
            <a class="link {{ $key == $page ? 'selected' : '' }}" href="{{ route($key) }}"><i
                    data-lucide="{{ $icon }}"></i>{{ $name }}</a>
        @endforeach
        <form action="/logout" method="post">@csrf<button class="link"><i data-lucide="log-out"></i>Log out</button>
        </form>
    </aside>
    <main class="app">
        <header><button class="mobile" onclick="document.body.classList.toggle('opened')"><i
                    data-lucide="menu"></i></button>
            <h1>{{ $nav[$page][0] }}</h1><span class="date"><i
                    data-lucide="calendar"></i>{{ today()->format('D, M j, Y') }}</span>
            <button class="bell" data-open="alerts"><i data-lucide="bell"></i><b
                    {{ $unread ? '' : 'hidden' }}></b></button><a class="profile"
                href="/settings"><strong>{{ mb_strtoupper(mb_substr($u->name, 0, 1)) }}</strong><span>{{ $u->name }}</span><i
                    data-lucide="chevron-down"></i></a>
        </header>
        <div class="content">
            @if ($page == 'dashboard')
                <div class="between intro">
                    <div>
                        <h2>Good {{ now()->hour < 12 ? 'morning' : (now()->hour < 18 ? 'afternoon' : 'evening') }},
                            {{ str($u->name)->before(' ') }}!</h2>
                        <p>Here’s your academic overview for today.</p>
                    </div>
                    <div class="row"><button class="outline" data-course=""><i data-lucide="plus"></i>Add
                            course</button><button class="primary" data-task=""><i data-lucide="plus"></i>Add
                            task</button></div>
                </div>
            @endif
            @if (in_array($page, ['dashboard', 'analytics']))
                <div class="stats">
                    @foreach ([['list-todo', 'Active tasks', $active->count(), 'purple'], ['circle-check-big', 'Completed', $tasks->count() - $active->count(), 'green'], ['calendar-clock', 'Due in 7 days', $upcoming->where('due', '<', today()->addDays(7)->toDateString())->count(), 'orange'], ['clock-3', 'Study this week', $week->completed . ' / ' . $u->capacity . 'h', 'blue']] as [$icon, $label, $number, $color])
                        <section class="card stat"><span class="tile {{ $color }}"><i
                                    data-lucide="{{ $icon }}"></i></span>
                            <div>{{ $label }}<strong>{{ $number }}</strong></div>
                        </section>
                    @endforeach
                </div>
            @endif
            @if ($page == 'dashboard')
                <div class="grid">
                    <div class="stack">
                        <section class="card">
                            <div class="between">
                                <h3>Upcoming deadlines</h3><a href="/calendar">View calendar <i
                                        data-lucide="arrow-up-right"></i></a>
                            </div>
                            @include('list', ['items' => $upcoming->take(4)])
                        </section>@include('chart')
                    </div>
                    <div class="stack">@include('focus')
                        <section class="card">
                            <div class="between">
                                <h3>Priority overview</h3><a href="/matrix"><i data-lucide="arrow-up-right"></i></a>
                            </div>
                            @foreach (['Critical', 'Upcoming', 'On Track'] as $label)
                                @php($count = $active->filter(fn($t) => $t->priority() == $label)->count())
                                <div class="between priority"><span><em
                                            class="{{ str($label)->before(' ') }}"></em>{{ $label }}</span><b>{{ $count }}</b>
                                </div>
                            @endforeach
                        </section>
                    </div>
                </div>
            @elseif($page == 'timer')
                <div class="solo">@include('focus')</div>
            @elseif($page == 'analytics')
                @include('analytics')
            @elseif($page == 'courses')
                @include('courses')
            @elseif($page == 'settings')
                @include('settings')
            @else
                @include('planner')
            @endif
        </div>
    </main>
    @include('dialogs')
    <script>
        window.study =
            {{ Illuminate\Support\Js::from(['state' => $state, 'user' => $u->id, 'enabled' => $u->alerts_enabled, 'focus' => $u->focus, 'courses' => $courses, 'tasks' => $tasks->values(), 'weeks' => $weeks->values(), 'capacity' => $u->capacity]) }}
    </script>
</x-shell>
