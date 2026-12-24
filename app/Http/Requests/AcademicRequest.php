<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AcademicRequest extends FormRequest
{
    public function rules(): array
    {
        $u = $this->user();

        return match ($this->route()->getName()) {
            'courses.save' => ['name' => 'required|string|max:90', 'instructor' => 'required|string|max:90', 'code' => ['required', 'string', 'max:20', Rule::unique('courses')->where('user_id', $u->id)->ignore((int) $this->route('id'))], 'color' => 'required|regex:/^#[a-fA-F0-9]{6}$/'],
            'tasks.save' => ['title' => 'required|string|max:120', 'course_id' => ['required', 'integer', Rule::exists('courses', 'id')->where('user_id', $u->id)], 'due' => 'required|date_format:Y-m-d', 'revision' => 'nullable|date', 'effort' => 'required|numeric|min:0.1|max:500', 'status' => 'required|in:Pending,In Progress,Completed', 'progress' => 'required|integer|min:0|max:100', 'type' => 'required|in:Assignment,Exam,Quiz,Milestone'],
            'profile' => ['name' => 'required|string|max:100', 'email' => ['required', 'email', 'max:200', Rule::unique('users')->ignore($u)], 'capacity' => 'required|integer|between:1,168', 'focus' => 'required|integer|between:1,180', 'short_break' => 'required|integer|between:1,60', 'long_break' => 'required|integer|between:1,60', 'lead' => 'required|integer|between:0,720', 'password' => 'nullable|string|confirmed|min:8|max:72', 'current_password' => 'required_with:password|nullable|current_password', 'alerts_enabled' => 'required|boolean']
        };
    }
}
