<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEmployeeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->user()?->hasRole('admin') ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'user_id' => 'required|exists:users,id|unique:employees',
            'employee_id' => 'required|unique:employees|string|max:50',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'department' => 'nullable|string|max:100',
            'position' => 'nullable|string|max:100',
            'salary' => 'required|numeric|min:0|max:999999999.99',
            'allowance' => 'nullable|numeric|min:0|max:999999999.99',
            'status' => 'nullable|in:active,inactive,on_leave,resigned',
            'hired_date' => 'nullable|date',
            'notes' => 'nullable|string|max:1000',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'user_id.required' => 'User is required',
            'user_id.unique' => 'This user is already registered as an employee',
            'employee_id.required' => 'Employee ID is required',
            'employee_id.unique' => 'This Employee ID already exists',
            'salary.required' => 'Salary is required',
            'salary.numeric' => 'Salary must be a number',
        ];
    }
}
