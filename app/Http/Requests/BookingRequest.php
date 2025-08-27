<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'guest';
    }

    public function rules(): array
    {
        return [
            'listing_id'       => 'required|exists:listings,id',
            'check_in'         => ['required', 'date', 'after_or_equal:today'],
            'check_out'        => ['required', 'date', 'after:check_in'],
            'adults'           => 'required|integer|min:1',
            'children'         => 'nullable|integer|min:0',
            'infants'          => 'nullable|integer|min:0',
            'pets'             => 'nullable|integer|min:0',
            'phone_number'     => 'required|string|min:8|max:20',
            'special_requests' => 'nullable|string|max:1000',
            'terms_accepted'   => 'required|accepted',
            'total_price'      => 'required|numeric|min:0',
            'pay_status'       => ['nullable', Rule::in(['unpaid', 'paid', 'refunded'])],
            'status'           => ['nullable', Rule::in(['pending', 'confirmed', 'cancelled'])],
            'transaction_id'   => ['nullable', 'string', 'max:255'],
            'payment_screenshot' => 'nullable|file|image|mimes:jpeg,png,jpg|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'terms_accepted.accepted' => 'You must accept the Terms and Conditions.',
            'check_out.after'         => 'Check-out must be after check-in.',
            'check_in.after_or_equal' => 'Check-in date must be today or later.',
        ];
    }
}
