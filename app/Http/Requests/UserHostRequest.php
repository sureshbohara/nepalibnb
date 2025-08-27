<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserHostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone_number' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['required', 'string', 'max:100'],
            'country' => ['required', 'string', 'max:100'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'is_host' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Please enter your full name.',
            'name.max' => 'Your name cannot exceed 255 characters.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email is already registered.',
            'email.max' => 'Your email cannot exceed 255 characters.',
            'phone_number.required' => 'Please enter your phone number.',
            'phone_number.max' => 'Your phone number cannot exceed 20 characters.',
            'address.required' => 'Please enter your address.',
            'address.max' => 'Your address cannot exceed 255 characters.',
            'city.required' => 'Please enter your city.',
            'city.max' => 'Your city cannot exceed 100 characters.',
            'state.required' => 'Please enter your state.',
            'state.max' => 'Your state cannot exceed 100 characters.',
            'country.required' => 'Please enter your country.',
            'country.max' => 'Your country cannot exceed 100 characters.',
            'password.required' => 'Please enter a password.',
            'password.min' => 'Your password must be at least 8 characters long.',
            'password.confirmed' => 'The password confirmation does not match.',
            'is_host.boolean' => 'The host selection must be a valid choice.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_host' => $this->has('is_host') ? 1 : 0,
        ]);
    }
}