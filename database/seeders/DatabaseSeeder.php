<?php

namespace Database\Seeders;

use App\Models\User;
use App\Services\Urgency;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local', 'testing') || User::whereEmail('demo@example.test')->exists()) {
            return;
        }
        $password = \Illuminate\Support\Str::password(20);
        if (app()->environment('local')) {
            $this->command?->info("Demo login: demo@example.test / $password");
        }
        $u = User::factory()->create(['name' => 'Nour Ali', 'email' => 'demo@example.test', 'password' => $password]);
        foreach ([['CS301', 'Software Engineering', 'Dr. Omar', '#7963e6'], ['MATH210', 'Calculus II', 'Prof. Salem', '#159e88'], ['CS220', 'Data Structures', 'Dr. Sara', '#df802e'], ['DES104', 'Interaction Design', 'Dr. Lina', '#4382df']] as $i => [$code,$name,$instructor,$color]) {
            $courses[$i] = $u->courses()->create(compact('code', 'name', 'instructor', 'color'));
        }
        foreach ([['Sprint report', 'Assignment', 0, 4], ['Integration quiz', 'Quiz', 2, 2], ['Binary search trees', 'Assignment', 3, 5], ['Prototype review', 'Milestone', 6, 3], ['Architecture final', 'Exam', 8, 12], ['Vector calculus', 'Exam', 9, 15], ['Graph traversal', 'Quiz', 15, 6], ['Usability study', 'Assignment', 23, 8], ['Requirements analysis', 'Milestone', -4, 6], ['Problem set 3', 'Assignment', -10, 8], ['Sorting lab', 'Assignment', -15, 5], ['Wireframes', 'Milestone', -21, 4]] as $i => [$title,$type,$days,$effort]) {
            $t = $u->tasks()->create(compact('title', 'type', 'effort') + ['course_id' => $courses[$i % 4]->id, 'status' => $days < 0 ? 'Completed' : ($i % 2 ? 'Pending' : 'In Progress'), 'progress' => $days < 0 ? 100 : ($i % 2 ? 0 : 35), 'due' => today()->addDays($days)->toDateString(), 'urgency' => 0]);
            if ($i % 2 == 0 || $days < 0) {
                $end = now()->addDays(min(0, $days))->subHours($i);
                $minutes = 45 + 15 * ($i % 5);
                $u->studySessions()->create(['task_id' => $t->id, 'mode' => 'Deep Work', 'started_at' => $end->copy()->subMinutes($minutes), 'ended_at' => $end, 'minutes' => $minutes, 'logged_at' => $end]);
            }
        }
        app(Urgency::class)->refresh($u);
    }
}
