<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TaskRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // return false;
        return true; // allow all users (for now)
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|max:255',
            'priority' => 'required|in:low,medium,high',
            'status' => 'required|in:pending,completed',
            'notes' => 'required|string|max:255',
            'due_date' => 'nullable|date',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'    => 'Please enter a task title.',
            'title.max'         => 'Task title must not exceed 255 characters.',
            'priority.required' => 'Select a priority for your task.',
            'priority.in'       => 'Priority must be Low, Medium, or High.',
            'status.required'   => 'Task status is required.',
            'status.in'         => 'Status must be either Pending or Completed.',
            'notes.required'    => 'Please enter a task notes.',
            'notes.max'         => 'Task notes must not exceed 255 characters.',
            'due_date.date'     => 'Please provide a valid date.',
        ];
    }
}
