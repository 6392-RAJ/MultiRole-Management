<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->hasAnyRole(['Admin','Manager']);
    }

    public function rules(): array
    {
        return [
            'title'=>'required|string|max:255',
            'description'=>'nullable|string',
            'priority'=>'required|in:low,medium,high',
            'status'=>'required|in:pending,in-progress,completed',
            'due_date'=>'required|date',
            'assigned_to'=>'required|exists:users,id'
        ];
    }
}