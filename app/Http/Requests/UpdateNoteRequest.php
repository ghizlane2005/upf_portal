<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateNoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isProfesseur() || $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        return [
            'cc1' => ['nullable', 'numeric', 'min:0', 'max:20'],
            'cc2' => ['nullable', 'numeric', 'min:0', 'max:20'],
            'examen' => ['nullable', 'numeric', 'min:0', 'max:20'],
            'session' => ['sometimes', 'string', 'max:50'],
            'annee_scolaire' => ['sometimes', 'string', 'max:20'],
        ];
    }
}
