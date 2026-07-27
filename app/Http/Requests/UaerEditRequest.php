<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UserEditRequest extends FormRequest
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
            'password'=> "required|string|max:255|min:8",
        ];
    }

    public function messages(){
        return [
            'password.required' => 'Password is required',
            'password.string' => 'Password must be a string',
            'password.max' => 'Password must not be more than 255 characters',
            'password.min' => 'Password must not be less than 8 characters',
        ];
    }
}
