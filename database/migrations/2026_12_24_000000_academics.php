<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->integer('capacity')->default(25);
            $t->integer('lead')->default(24);
            $t->integer('focus')->default(25);
            $t->integer('short_break')->default(5);
            $t->integer('long_break')->default(15);
            $t->boolean('alerts_enabled')->default(true);
            $t->json('timer')->nullable();
        });
        Schema::create('courses', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('code');
            $t->string('name');
            $t->string('instructor');
            $t->string('color');
            $t->timestamps();
            $t->unique(['user_id', 'code']);
        });
        Schema::create('tasks', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('course_id')->constrained()->cascadeOnDelete();
            $t->string('title');
            $t->string('type');
            $t->date('due');
            $t->float('effort');
            $t->string('status');
            $t->integer('progress');
            $t->integer('urgency');
            $t->dateTime('revision')->nullable();
            $t->timestamps();
            $t->index(['user_id', 'due']);
        });
        Schema::create('study_sessions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('task_id')->nullable()->constrained()->nullOnDelete();
            $t->string('mode');
            $t->dateTime('started_at');
            $t->dateTime('ended_at');
            $t->integer('minutes');
            $t->dateTime('logged_at');
            $t->timestamps();
            $t->index(['user_id', 'ended_at']);
        });
        Schema::create('workloads', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->date('week');
            $t->float('planned');
            $t->float('completed');
            $t->string('stress');
            $t->boolean('bottleneck')->default(false);
            $t->timestamps();
            $t->unique(['user_id', 'week']);
        });
        Schema::create('alerts', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('task_id')->nullable()->constrained()->cascadeOnDelete();
            $t->string('key');
            $t->string('type');
            $t->dateTime('trigger_at');
            $t->string('message');
            $t->boolean('delivered')->default(false);
            $t->boolean('read')->default(false);
            $t->timestamps();
            $t->unique(['user_id', 'key']);
            $t->index(['user_id', 'trigger_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alerts');
        Schema::dropIfExists('workloads');
        Schema::dropIfExists('study_sessions');
        Schema::dropIfExists('tasks');
        Schema::dropIfExists('courses');
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['capacity', 'lead', 'focus', 'short_break', 'long_break', 'alerts_enabled', 'timer']));
    }
};
