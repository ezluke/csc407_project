<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDonationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'Donation_Amount' => ['required', 'numeric', 'min:0.01'],
            'Donation_Date' => ['required', 'date'],
        ];
    }
}
