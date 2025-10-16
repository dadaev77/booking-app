<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'service_id' => 'required|exists:services,id',
            'client_name' => [
                'required',
                'string',
                'min:2',
                'max:12',
                'regex:/^[a-zA-Z\p{Cyrillic}]{2,12}$/u'
            ],
            'client_phone' => [
                'required',
                'regex:/^\+7[0-9]{10}$/'
            ],
            'date' => 'required|date',
            'time' => 'required|string',
        ];
    }

    public function messages(): array
    {
        return [
            'client_name.required' => 'Введите имя.',
            'client_name.min' => 'Имя слишком короткое (минимум 2 символа).',
            'client_name.max' => 'Имя не должно быть длиннее 12 символов.',
            'client_name.regex' => 'Имя может содержать только буквы кириллицы и/или латиницы, без пробелов и цифр.',
            'client_phone.required' => 'Введите номер телефона.',
            'client_phone.regex' => 'Введите корректный российский номер в формате +7XXXXXXXXXX.'
        ];
    }
}
