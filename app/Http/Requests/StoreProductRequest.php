<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreProductRequest extends FormRequest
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
            'name' => ['required', 'string' ,'max:255'],
            'price' => ['required','numeric'],
            'description' => ['nullable','string'],
        ];
    }
    public function failedValidation(\Illuminate\Contracts\Validation\Validator $validator){
        //
        $response = response()->json([
            'message' => 'Validation failed',
            'errors'  => $validator->errors()
        ], 422);

        throw new HttpResponseException($response);
    }
    public function messages(): array
{
    return [
        'name.required' => 'The name field is required.',
        'name.string'   => 'The name must be a string.',
        'name.max'      => 'The name may not be greater than 255 characters.',

        'price.required' => 'The price field is required.',
        'price.numeric'  => 'The price must be a number.',
        'price.min'      => 'The price must be at least 1.',
    ];
}


}
