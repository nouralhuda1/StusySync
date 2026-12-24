<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WorkspaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_account_and_pages()
    {
        $this->get('/')->assertRedirect('/login');
        $data = ['email' => 'hello@example.com', 'password' => 'pass1234'];
        $this->post('/register', $data + ['name' => 'Hello', 'password_confirmation' => 'pass1234'])->assertRedirect('/');
        $this->assertAuthenticated();
        $this->post('/logout');
        $this->assertGuest();
        $this->post('/login', $data);
        $this->assertAuthenticated();
        $this->seed();
        $this->actingAs(User::whereEmail('demo@example.test')->firstOrFail());
        foreach (['/', '/calendar', '/timer', '/matrix', '/analytics', '/courses', '/settings'] as $page) {
            $this->get($page)->assertOk();
        }
    }

    public function test_academics()
    {
        $u = User::factory()->create();
        $this->actingAs($u);
        $c = ['code' => 'CS', 'name' => 'Coding', 'color' => '#123456', 'instructor' => 'Omar'];
        $this->post('/courses', $c)->assertSessionHasNoErrors();
        $id = $u->courses()->firstOrFail()->id;
        $c['code'] = 'CS1';
        $this->post("/courses/$id", $c);
        $this->assertDatabaseHas('courses', $c);
        $d = ['course_id' => $id, 'title' => 'My deadline', 'effort' => 26, 'status' => 'Pending', 'progress' => 0, 'due' => today()->toDateString(), 'type' => 'Quiz', 'revision' => now()->subHour()->toDateTimeString()];
        $this->post('/tasks', ['effort' => -1] + $d)->assertSessionHasErrors('effort');
        $this->post('/tasks', $d)->assertSessionHasNoErrors();
        $t = $u->tasks()->firstOrFail();
        $this->assertEquals(99, $t->urgency);
        $this->get('/calendar?type=Exam')->assertDontSee('class="event" data-task="'.$t->id.'"', false);
        $this->get('/calendar?type=Quiz&status=Pending&course_id='.$id)->assertSee('class="event" data-task="'.$t->id.'"', false);
        $this->get('/analytics')->assertSee('Critical');
        $this->assertEquals(3, $u->alerts()->whereDelivered(true)->count());
        $this->assertEquals(8, $u->workloads()->count());
        $this->post('/alerts');
        $this->assertEquals(0, $u->alerts()->whereRead(false)->count());
        $this->actingAs(User::factory()->create());
        $this->get('/')->assertDontSee('My deadline');
        $this->delete("/courses/$id")->assertNotFound();
        $this->post('/tasks', $d)->assertSessionHasErrors('course_id');
        $this->delete("/tasks/$t->id")->assertNotFound();
        $this->actingAs($u);
        $this->post("/tasks/$t->id", ['status' => 'Completed'] + $d);
        $this->assertEquals(0, $t->refresh()->urgency);
        $this->delete("/tasks/$t->id");
        $this->assertDatabaseCount('tasks', 0);
        $this->delete("/courses/$id");
        $this->assertDatabaseCount('courses', 0);
    }

    public function test_settings_and_pomodoro()
    {
        $this->seed();
        $u = User::first();
        $this->actingAs($u);
        $password = \Illuminate\Support\Str::password(20);
        $u->update(['password' => $password]);
        $d = ['name' => 'Demo' , 'email' => $u->email, 'capacity' => 18, 'focus' => 20, 'short_break' => 4, 'long_break' => 12, 'lead' => 12, 'alerts_enabled' => 1, 'password' => 'NewPassword9', 'password_confirmation' => 'NewPassword9'];
        $this->post('/profile', $d)->assertSessionHasErrors('current_password');
        $this->post('/profile', $d + ['current_password' => $password])->assertSessionHasNoErrors();
        $this->assertTrue(\Hash::check('NewPassword9', $u->refresh()->password));
        $this->assertEquals(18, $u->capacity);
        $t = $u->tasks()->where('status', 'Pending')->first();
        $this->postJson('/focus', ['action' => 'start', 'mode' => 'Pomodoro', 'minutes' => 1, 'task_id' => $t->id])->assertJsonPath('timer.minutes', 20);
        $this->travel(20)->minutes();
        $this->postJson('/focus', ['action' => 'sync'])->assertJsonPath('timer.rest', true)->assertJsonPath('timer.minutes', 4);
        $this->travel(5)->minutes();
        $this->postJson('/focus', ['action' => 'sync'])->assertJsonPath('timer', null);
        $this->assertEquals(20, $t->studySessions()->sum('minutes'));
    }

    public function test_timer()
    {
        $this->seed();
        $u = User::first();
        $this->actingAs($u);
        $t = $u->tasks()->where('status', 'Pending')->first();
        $count = $u->studySessions()->count();
        $data = ['action' => 'start', 'mode' => 'Custom', 'minutes' => 1, 'task_id' => $t->id];
        $this->actingAs(User::factory()->create())->postJson('/focus', $data)->assertNotFound();
        $this->actingAs($u);
        $token = $this->postJson('/focus', $data)->assertOk()->json('timer.start');
        $this->travel(20)->seconds();
        $this->get('/timer')->assertOk();
        $this->postJson('/focus', ['action' => 'pause', 'token' => $token])->assertJsonPath('timer.until', null);
        $this->travel(100)->seconds();
        $this->get('/');
        $this->assertEquals($count, $u->studySessions()->count());
        $this->postJson('/focus', ['action' => 'resume', 'token' => $token]);
        $this->travel(41)->seconds();
        $this->get('/');
        $this->get('/');
        $this->assertEquals($count + 1, $u->studySessions()->count());
        $s = $u->studySessions()->latest('id')->first();
        $this->assertEquals(1, $s->minutes);
        $this->delete("/tasks/$t->id");
        $this->assertNull($s->refresh()->task_id);
    }
}
