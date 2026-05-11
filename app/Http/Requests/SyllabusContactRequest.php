<?php

namespace App\Http\Requests;

use App\Rules\NoSpamWords;
use Illuminate\Foundation\Http\FormRequest;

/**
 * UNIT V: FormRequest validation.
 *
 * FormRequest separates validation from the controller so controllers remain
 * focused on application flow. CSRF is still handled by Laravel web middleware.
 */
class SyllabusContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email'],
            'message' => ['required', 'string', 'min:10', new NoSpamWords],
            'attachment' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf,txt', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Please enter your name.',
            'email.email' => 'Please enter a valid email address.',
            'message.min' => 'The message should be at least 10 characters.',
            'attachment.mimes' => 'Only JPG, PNG, PDF, and TXT files are allowed.',
        ];
    }
}
