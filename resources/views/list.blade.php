@forelse($items as $t)
    <button class="task" data-task="{{ $t->id }}" style="--tag:{{ $t->course->color }}">
        <span class="tile"><i
                data-lucide="{{ ['Assignment' => 'file-text', 'Exam' => 'graduation-cap', 'Quiz' => 'clipboard-check', 'Milestone' => 'flag'][$t->type] }}"></i></span>
        <span class="grow"><b>{{ $t->title }}</b><small>{{ $t->course->code }} · {{ $t->type }} ·
                {{ $t->status }}</small>
            @if ($page != 'dashboard')
                <small>{{ $t->progress }}% complete · {{ round($t->study_sessions_sum_minutes / 60, 2) }}h studied ·
                    {{ $t->effort }}h planned · Score {{ $t->urgency }}</small>
            @endif
        </span>
        <span class="due"><i
                data-lucide="calendar-days"></i>{{ Carbon\Carbon::parse($t->due)->format('M j, Y') }}</span>
        <span class="badge {{ str($t->priority())->before(' ') }}">{{ $t->priority() }}</span>
    </button>
@empty<p class="empty">No deadlines here. Add a task to plan your next study session.</p>
@endforelse
