<div class="between intro">
    <h2>My courses</h2><button class="primary" data-course=""><i data-lucide="plus"></i>Add course</button>
</div>
<div class="stack">
    @forelse($courses as $c)
        @php($related = $tasks->where('course_id', $c->id))
        <section class="card" style="border-left:5px solid {{ $c->color }}">
            <div class="between">
                <h3>{{ $c->code }} · {{ $c->name }}</h3><button class="outline"
                    data-course="{{ $c->id }}">Edit course</button>
            </div>
            <p>{{ $c->instructor }} · {{ round($related->sum('study_sessions_sum_minutes') / 60, 2) }}h studied</p>
            <details>
                <summary>{{ $related->count() }} tasks</summary>@include('list', ['items' => $related])
            </details>
        </section>
    @empty<section class="card">Add your first course to start organizing deadlines.</section>
    @endforelse
</div>
