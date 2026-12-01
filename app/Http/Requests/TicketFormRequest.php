<?php

namespace App\Http\Requests;

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

abstract class TicketFormRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Build shared validation rules for creating and updating tickets.
     *
     * @return array<string, array<int, mixed>>
     */
    protected function ticketRules(bool $requireStatus = true): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'category_id' => ['required', 'integer', Rule::exists('categories', 'id')],
            'priority' => ['required', Rule::enum(TicketPriority::class)],
            'status' => [$requireStatus ? 'required' : 'nullable', Rule::enum(TicketStatus::class)],
            'due_at' => ['nullable', 'date'],
            'reporter_name' => ['required', 'string', 'max:120'],
            'reporter_email' => ['nullable', 'email', 'max:150'],
            'location' => ['nullable', 'string', 'max:150'],
            'assignee_name' => ['nullable', 'string', 'max:120'],
        ];
    }

    /**
     * Get Indonesian validation error messages for ticket fields.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        $enumRule = Enum::class;

        return [
            'title.required' => 'Judul tiket wajib diisi.',
            'title.max' => 'Judul tiket maksimal 255 karakter.',
            'description.required' => 'Deskripsi masalah wajib diisi.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.integer' => 'Kategori tidak valid.',
            'category_id.exists' => 'Kategori yang dipilih tidak ditemukan.',
            'priority.required' => 'Prioritas tiket wajib dipilih.',
            "priority.{$enumRule}" => 'Prioritas tiket tidak valid.',
            'status.required' => 'Status tiket wajib dipilih.',
            "status.{$enumRule}" => 'Status tiket tidak valid.',
            'due_at.date' => 'Format target penyelesaian tidak valid.',
            'reporter_name.required' => 'Nama pelapor wajib diisi.',
            'reporter_name.max' => 'Nama pelapor maksimal 120 karakter.',
            'reporter_email.email' => 'Format email pelapor tidak valid.',
            'reporter_email.max' => 'Email pelapor maksimal 150 karakter.',
            'location.max' => 'Lokasi maksimal 150 karakter.',
            'assignee_name.max' => 'Nama petugas maksimal 120 karakter.',
        ];
    }
}
