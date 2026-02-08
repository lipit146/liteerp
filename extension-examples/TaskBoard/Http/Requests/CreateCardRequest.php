<?php

namespace Extensions\TaskBoard\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateCardRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string'],
            'description' => ['nullable', 'string'],
            'list_id' => ['required', 'integer'],
            'due_at' => ['nullable', 'date'],
        ];
    }
}
