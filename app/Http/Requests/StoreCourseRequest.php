<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreCourseRequest extends FormRequest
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
            'title' => 'required|string|min:3|max:100',
            'description' => 'required|string|min:20|max:400',
            'category_id' => 'required|string',
            'price' => 'required|numeric|min:0|max:100000000',
            'original_price' => 'required|numeric|min:0|max:100000000',
            'level' => 'required|string',
            'thumbnail' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
        ];
    }
}
