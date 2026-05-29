<?php

namespace App\Http\Requests;

use App\Rules\ValidDueDate;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTaskRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->user()?->can("update", $this->route('task'));
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'priority' => ['nullable', Rule::in(['high', 'medium', 'low'])],
            'is_completed' => ['nullable', 'boolean'],
            'due_date' => [
                'nullable',
                'date',
                Rule::when(
                    !($this->input('is_completed') ?? false),
                    [
                        'after' => now()->toDateString(),
                    ]
                ),
                new ValidDueDate(),
            ]
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Le titre de la tâche est obligatoire.',
            'title.max' => 'Le titre doit contenir 255 caractères au maximum.',
            'priority.in' => 'La priorité doit être l’un des valeurs suivantes : high, medium, low.',
            'is_completed.boolean' => 'Le champ is_completed doit être vrai ou faux.',
            'due_date.date' => 'La date d’échéance doit être une date valide.',
            'due_date.after' => 'La date d’échéance doit être postérieure à aujourd’hui (sauf si la tâche est complétée).',
        ];
    }
}
