<div class="stack">
    @include('chart')
    <section class="card">
        <h3>Study trends</h3>
        <p>{{ round($total / 60, 2) }}h logged overall · {{ round($week->completed / now()->dayOfWeekIso, 2) }}h per day this
            week · {{ $weeks->get(1)->planned }}h planned next week</p>
        <p>Stress reflects planned hours divided by capacity. Low under 50%, Moderate from 50%, High from 80%, Critical
            above 100%. A bottleneck means over capacity, at least five deadlines or two exams.</p>
        @foreach ($weeks as $i => $w)
            <div class="between priority"><b>{{ Carbon\Carbon::parse($w->week)->format('M j') }}
                    {{ $i === 0 ? '· This week' : '' }}</b><span>{{ $w->planned }}h planned · {{ $w->completed }}h
                    logged</span><span class="badge {{ $w->bottleneck ? 'Critical' : 'purple' }}">{{ $w->stress }}
                    {{ $w->bottleneck ? '· Bottleneck' : '' }}</span></div>
        @endforeach
    </section>
</div>
