<?php

namespace App\Http\Requests;

use App\Enums\TicketStatus;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class UpdateTicketStatusRequest extends FormRequest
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
            'status' => ['required', Rule::enum(TicketStatus::class)],
        ];
    }

    /**
     * Get Indonesian validation messages for status updates.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        $enumRule = Enum::class;

        return [
            'status.required' => 'Status tiket wajib dipilih.',
            "status.{$enumRule}" => 'Status tiket tidak valid.',
        ];
    }
}
