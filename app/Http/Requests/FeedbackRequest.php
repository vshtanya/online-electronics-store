<?php

namespace App\Http\Requests;

use App\Rules\BelarusPhone;
use App\Rules\RealEmail;
use Illuminate\Foundation\Http\FormRequest;

class FeedbackRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('phone')) {
            $this->merge(['phone' => BelarusPhone::normalize($this->input('phone'))]);
        }
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => ['required', new RealEmail, 'max:255'],
            'phone' => ['required', new BelarusPhone],
            'message' => 'required|string|min:5|max:2000',
            'additional' => 'nullable|string|max:2000',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Укажите имя',
            'email.required' => 'Укажите email',
            'phone.required' => 'Укажите телефон',
            'message.required' => 'Напишите сообщение',
            'message.min' => 'Сообщение слишком короткое (минимум 5 символов)',
        ];
    }
}
