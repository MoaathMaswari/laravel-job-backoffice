<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CompanyCreateRequest extends FormRequest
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
            'name'=> "required|string|max:255|unique:companies,name",
            'address'=> "required|string|max:255",
            'industry'=> "required|string|max:255",
            'website'=> "nullable|url|max:255",

            'owner' => 'required|max:255|string',
            'email' => 'required|max:255|email|unique:users,email',
            'password' => 'required|min:8|max:255'
        ];
    }

    public function messages(){
        return [
            'name.required' => 'Company name is required',
            'name.string' => 'Company name must be a string',
            'name.max' => 'Company name must not be more than 255 characters',
            'name.unique' => 'This company name is taken',

            'address.required' => 'Company adress is required',
            'address.string' => 'Company adress must be a string',
            'address.max' => 'Company adress must not be more than 255 characters',

            'industry.required' => 'Company industry is required',
            'industry.string' => 'Company industry must be a string',
            'industry.max' => 'Company industry must not be more than 255 characters',

            'website.url' => 'Company website must be a URL',
            'website.max' => 'Company website must not be more than 255 characters',

            'owner.required' => 'Owner name is required',
            'owner.string' => 'Oame name must be a string',
            'owner.max' => 'Oner name must not be more than 255 characters',

            'email.required' => 'Email is required',
            'email.string' => 'Email must be a string',
            'email.max' => 'Email must not be more than 255 characters',
            'email.unique' => 'This email is taken',

            'password.required' => 'Password is required',
            'password.max' => 'Password must not be more than 255 characters',
            'password.min' => 'Password must not be less than 8 characters',




        ];
    }
}
