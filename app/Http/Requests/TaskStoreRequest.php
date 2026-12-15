<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class TaskStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title'          => 'required|string|max:255',
            'description'    => 'nullable|string',
            'assigned_to_id' => 'nullable|exists:users,id',
            // 'project_id' => 'required'
            'status'         => 'required|in:todo,in_progress,done',
            'priority'       => 'required|in:low,medium,high',
            'due_date'       => 'nullable|date|after_or_equal:today',
            'tags'           => 'nullable|array',
            'tags.*'         => 'distinct|exists:tags,id',
        ];
    }
}
