<section class="card focus">
    <div class="between">
        <h3><i data-lucide="timer"></i>Focus timer</h3><a href="{{ $page == 'timer' ? '/settings' : '/timer' }}"><i
                data-lucide="{{ $page == 'timer' ? 'settings' : 'expand' }}"></i></a>
    </div>
    <form id="clock">
        <fieldset>
            <div class="tabs">
                @foreach (['Pomodoro', 'Deep Work', 'Custom'] as $mode)
                    <label><input type="radio" name="mode" value="{{ $mode }}"
                            @checked($loop->first)>{{ $mode }}</label>
                @endforeach
            </div>
            <div id="lengths" class="row" hidden><label>Focus (min)<input type="number" name="minutes"
                        value="50" min="1" max="480" required></label><label>Break (min)<input
                        type="number" name="break" value="10" min="0" max="120"></label></div>
            <div class="ring">
                <div><strong id="time">--:--</strong><span id="phase">Focus time</span></div>
            </div>
            <select name="task_id" required aria-label="Course and task">
                @foreach ($tasks as $t)
                    @if ($t->status != 'Completed' || $t->id == ($state['timer']['task_id'] ?? null))
                        <option value="{{ $t->id }}">{{ $t->course->code }} · {{ $t->title }}</option>
                    @endif
                @endforeach
            </select>
        </fieldset>
        <div class="row">
            @if ($active->count() || $state['timer'])
                <button class="primary grow" id="start">Start focus</button><button type="button" class="outline"
                id="reset" aria-label="Reset"><i data-lucide="rotate-ccw"></i></button>@else<button
                    type="button" class="primary grow" data-task="">Add a task to start</button>
            @endif
        </div>
    </form>
</section>
