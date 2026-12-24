<?php

namespace Tests\Unit;

use App\Models\Task;
use App\Services\Urgency;
use Tests\TestCase;

class UrgencyTest extends TestCase
{
    public function test_urgency()
    {
        $t = new Task(['effort' => 5, 'status' => 'Pending', 'progress' => 0, 'due' => today()->subDay()->toDateString()]);
        $s = new Urgency;
        $this->assertSame(100, $s->score($t));
        $t->due = today()->addDays(5)->toDateString();
        $this->assertSame(65, $s->score($t));
        $t->status = 'In Progress';
        $t->progress = 50;
        $this->assertSame(50, $s->score($t));
        $t->status = 'Completed';
        $this->assertSame(0, $s->score($t));
    }
}
