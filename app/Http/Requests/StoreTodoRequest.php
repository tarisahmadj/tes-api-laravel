<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTodoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'       => 'required|string',
            'assignee'    => 'nullable|string',
            'due_date'    => 'required|date|after_or_equal:today',
            'time_tracked'=> 'numeric',
            'status'      => 'in:pending,open,in_progress,completed',
            'priority'    => 'required|in:low,medium,high',
        ];
    }
}
