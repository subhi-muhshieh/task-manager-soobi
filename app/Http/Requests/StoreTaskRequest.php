<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreTaskRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:40',
            'description' => 'nullable|string',
            'priority' => 'required|integer|min:1|max:5',
            'user_id' => 'required|exists:users,id',
        ];
    }

    public function messages(): array
    {
        return [
            'title.string' => 'The title must be a string dumbass',
            'title.max' => 'Tf you tryna achieve? only up to 40 characters',
            'description.string' => 'Seriously? you want to do a "true"? a string bitch',
            'priority.integer' => 'Wtf, this has a priority of a clause? a number you dumb fuck',
            'priority.min' => 'If this has no priority, why would you add it? your first priority should be your first priority, 1',
            'priority.max' => 'Ok shut up, on a scale from 1 to 5',
        ];
    }
}
