<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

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
        $isUpdate = $this->isMethod('put'); // Check if the request is a PUT (update) request
        $productId = $this->route('product'); // Get the product ID from the route

        // Basic validation rules
        $rules = [
            'Supplier_name' => 'required',
            'category_id' => 'required|exists:categories,category_id',
            'make_id' => 'required|exists:makes,make_id',
            'model' => 'required|string',
            'serial_No' => [
                'required',
                'regex:/^[a-zA-Z0-9]+$/', // Allows only letters and numbers
                $isUpdate ? 'unique:products,serial_No,' . $productId . ',product_id' : 'unique:products',
            ],
            // 'serial_No' => [
            //     'required',
            //     'integer',
            //     $isUpdate ? 'unique:products,serial_No,' . $productId . ',product_id' : 'unique:products',
            // ],
            'condition_status' => 'required|string',
            'price' => 'required|numeric|min:0|max:1000000000000',
            //'price' => 'required|numeric|min:0|max:999999.99',
            'purchase_date' => 'required|date|before_or_equal:today',
            //'purchase_date' => 'required|date|before_or_equal:' . (date('Y') + 1) . '-12-31',
        ];

        // Handle additional fields
        $additionalFields = $this->input('additional_fields', []);

        if (is_array($additionalFields)) {
            foreach ($additionalFields as $field => $value) {
                // Set custom validation rules for each additional field
                // Assuming that each additional field is a string and not required
                $rules["additional_fields.$field"] = 'sometimes|nullable|string';
            }
        }

        return $rules;
    }

    /**
     * Get custom error messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        $messages = [
            'Supplier_name.required' => 'The supplier name is required.',
            'category_id.required' => 'The category name is required.',
            'category_id.exists' => 'The selected category does not exist.',
            'make_id.required' => 'The make name is required.',
            'make_id.exists' => 'The selected make does not exist.',
            'model.required' => 'The model is required.',
            'model.string' => 'The model must be a string.',
            'serial_No.required' => 'The serial number is required.',
            'serial_No.regex' => 'The serial number must consist of letters and numbers only.',
            'serial_No.unique' => 'The serial number has already been taken.',
            'condition_status.required' => 'The condition status is required.',
            'condition_status.string' => 'The condition status must be a string.',
            'purchase_date.required' => 'The purchase date is required.',
            'purchase_date.date' => 'The purchase date must be a valid date.',
            'purchase_date.before_or_equal' => 'The purchase date must be before or equal to the end of the current year.',
            'price.required' => 'The price field is required.',
            'price.numeric' => 'The price must be a number.',
            'price.min' => 'The price must be at least 0.',
            'price.max' => 'The price may not be greater than 999999.99.',
        ];

        $additionalFields = $this->input('additional_fields', []);

        if (is_array($additionalFields)) {
            foreach ($additionalFields as $field => $value) {
                // Custom messages for additional fields
                $messages["additional_fields.$field.required"] = 'The ' . $field . ' field is required.';
                $messages["additional_fields.$field.string"] = 'The ' . $field . ' field must be a string.';
            }
        }

        return $messages;
    }

}