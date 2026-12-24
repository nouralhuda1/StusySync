<section class="card">
    <div class="between">
        <h3>Weekly workload</h3><span class="badge {{ $week->bottleneck ? 'Critical' : 'On' }}">{{ $week->stress }}
            stress</span>
    </div>
    <div class="chart"><canvas id="chart" aria-label="Weekly study hours"></canvas></div>
</section>
