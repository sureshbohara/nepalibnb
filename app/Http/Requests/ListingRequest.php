<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ListingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'user_id' => 'nullable|exists:users,id',
            'category_id' => 'nullable|exists:categories,id',
            'title' => 'required|string|max:255',
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('listings', 'slug')->ignore($this->route('listing')?->id),
            ],
            'description' => 'nullable|string',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'province' => 'required|string|max:100',
            'gallery.*' => 'image|max:2048',
            'house_rules' => 'nullable|array',
            'house_rules.*' => 'string|max:255',
            'accommodate' => 'nullable|array',
            'accommodate.*.label' => 'required_with:accommodate.*.value|string|max:255',
            'accommodate.*.value' => 'required_with:accommodate.*.label|string|max:255',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'new_price' => 'required|numeric|min:0',
            'cleaning_fee' => 'nullable|numeric|min:0',
            'service_fee' => 'nullable|numeric|min:0',
            'listing_type' => 'required',
            'cancellation_policy' => 'required|in:flexible,moderate,strict',
            'instant_bookable' => 'sometimes|boolean',
            'status' => ['nullable', 'boolean'],
            'views' => 'sometimes|integer|min:0',
            'amenities_id' => 'nullable|array',
            'amenities_id.*' => 'exists:amenities,id',
            'meta_keywords' => 'nullable|string',
            'meta_description' => 'nullable|string',
        ];

        if ($this->isMethod('post')) {
            $rules['image'] = 'required|file|image|mimes:jpeg,png,jpg,gif,webp|max:2048';
            $rules['gallery'] = 'required|array|min:4';
        } elseif ($this->isMethod('put') || $this->isMethod('patch')) {
            $rules['image'] = 'nullable|file|image|mimes:jpeg,png,jpg,gif,webp|max:2048';
            $rules['gallery'] = 'nullable|array|min:4'; 
        }

        return $rules;
    }

    public function prepareForValidation()
    {
        if ($this->has('instant_bookable')) {
            $this->merge([
                'instant_bookable' => filter_var($this->instant_bookable, FILTER_VALIDATE_BOOLEAN),
            ]);
        }
    }
}
