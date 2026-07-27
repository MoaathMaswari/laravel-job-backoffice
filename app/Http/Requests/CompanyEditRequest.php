<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CompanyEditRequest extends FormRequest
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
            'name'=> "required|string|max:255|unique:companies,name,{$this->route('company')}",
            'address'=> "required|string|max:255",
            'industry'=> "required|string|max:255",
            'website'=> "nullable|url|max:255",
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
        ];
    }
}
