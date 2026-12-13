<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FeedbackRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => ['required', 'string', 'regex:/^\+?[0-9\s\-()]{7,20}$/'],
            'message' => 'required|string|min:5|max:2000',
            'additional' => 'nullable|string|max:2000',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Укажите имя',
            'email.required' => 'Укажите email',
            'email.email' => 'Некорректный email',
            'phone.required' => 'Укажите телефон',
            'phone.regex' => 'Некорректный номер телефона',
            'message.required' => 'Напишите сообщение',
            'message.min' => 'Сообщение слишком короткое (минимум 5 символов)',
        ];
    }
}