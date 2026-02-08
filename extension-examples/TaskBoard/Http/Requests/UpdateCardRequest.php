<?php

namespace Extensions\TaskBoard\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCardRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id' => ['required', 'integer'],
            'title' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'list_id' => ['nullable', 'integer'],
            'status' => ['nullable', 'string', 'in:todo,doing,done'],
            'due_at' => ['nullable', 'date'],
            'position' => ['nullable', 'integer'],
        ];
    }
}
