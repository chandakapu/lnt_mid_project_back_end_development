<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEmployeeRequest extends FormRequest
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
            'first_name' => ['required', 'string', 'min:5', 'max:20'],
            'last_name' => ['required', 'string', 'min:5', 'max:20'],
            'email' => ['required', 'email', 'unique:employees,email'],
            'age' => ['required', 'integer', 'min:21'],
            'address' => ['required', 'string', 'min:10', 'max:100'],
            'phone' => ['nullable', 'string', 'regex:/^08[0-9]{7,10}$/'],
            'employee_id' => ['required', 'string', 'unique:employees,employee_id'],
            'hire_date' => ['required', 'date'],
            'position' => ['nullable', 'string', 'max:255'],
            'salary' => ['nullable', 'numeric', 'min:0'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'manager_id' => ['nullable', 'exists:employees,id'],
            'status' => ['required', Rule::in(['active', 'inactive', 'terminated', 'on_leave'])],
            'notes' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'first_name.min' => 'Nama depan harus minimal 5 karakter.',
            'first_name.max' => 'Nama depan harus maksimal 20 karakter.',
            'last_name.min' => 'Nama belakang harus minimal 5 karakter.',
            'last_name.max' => 'Nama belakang harus maksimal 20 karakter.',
            'age.min' => 'Umur harus lebih dari 20 tahun.',
            'address.min' => 'Alamat harus minimal 10 karakter.',
            'address.max' => 'Alamat harus maksimal 100 karakter.',
            'phone.regex' => 'Nomor telepon harus 9-12 karakter dan dimulai dari 08.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'first_name' => 'first name',
            'last_name' => 'last name',
            'employee_id' => 'employee ID',
            'hire_date' => 'hire date',
            'department_id' => 'department',
            'manager_id' => 'manager',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Sanitize input data to prevent XSS BEFORE validation
        $this->sanitizeInput();
    }

    /**
     * Sanitize input data to prevent XSS attacks.
     */
    protected function sanitizeInput(): void
    {
        $sanitized = $this->all();

        $fields = ['first_name', 'last_name', 'email', 'address', 'phone', 'employee_id', 'position', 'notes'];
        foreach ($fields as $field) {
            if (isset($sanitized[$field]) && is_string($sanitized[$field])) {
                $sanitized[$field] = strip_tags(trim($sanitized[$field]));
            }
        }

        $this->replace($sanitized);
    }
}
