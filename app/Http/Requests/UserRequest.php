<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
{
    
    public function authorize()
    {
        return true;
    }

    public function rules()
        {
            $userId = $this->route('host');

            return [
                'name' => ['required', 'string', 'max:255'],
                'email' => [
                    'required',
                    'email',
                    Rule::unique('users', 'email')->ignore($userId),
                ],
                'password' => ['nullable', 'string', 'min:8'],
                'role' => ['required', 'in:guest,host'],
                'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],
                'phone_number' => ['nullable', 'string', 'max:20'],
                'bio' => ['nullable', 'string'],
                'is_verified' => ['boolean'],
                'status' => ['boolean'],
            ];
        }

   
    public function messages()
    {
        return [
            'name.required' => 'The name field is required.',
            'name.string' => 'The name must be a string.',
            'name.max' => 'The name may not be greater than 255 characters.',
            'email.required' => 'The email field is required.',
            'email.email' => 'The email must be a valid email address.',
            'password.required' => 'The password field is required.',
            'password.string' => 'The password must be a string.',
            'password.min' => 'The password must be at least 8 characters.',
            'role.required' => 'The role field is required.',
            'role.in' => 'The role must be either guest or host.',
            'image.image' => 'The image must be a valid image file.',
            'image.mimes' => 'The image must be a file of type: jpeg, png, jpg.',
            'image.max' => 'The image may not be greater than 2MB.',
            'phone_number.string' => 'The phone number must be a string.',
            'phone_number.max' => 'The phone number may not be greater than 20 characters.',
            'bio.string' => 'The bio must be a string.',
            'is_verified.boolean' => 'The verified status must be true or false.',
            'status.boolean' => 'The status must be true or false.',
        ];
    }
}