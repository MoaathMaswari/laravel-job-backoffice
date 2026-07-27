<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class JobCreateRequest extends FormRequest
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
            'title'=> "required|string|max:255|",
            'location'=> "required|string|max:255|",
            'type'=> "required|string|max:255|",
            'salary'=> "required|numeric",
            'description'=> "required|string|min:100",
            'company_id'=> "required|string|max:255|",
            'category_id'=> "required|string|max:255|",
        ];
    }

    public function messages(){
        return [
            'title.required' => 'Job title is required',
            'location.required' => 'Job location is required',
            'type.required' => 'Job type is required',
            'salary.required' => 'Job salary is required',
            'description.required' => 'Job description is required',
            'company_id.required' => 'Company is required',
            'category_id.required' => 'Job category is required',

        ];
    }
}
