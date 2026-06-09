<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreNoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isProfesseur() || $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        return [
            'user_id' => ['required', 'exists:users,id'],
            'module_id' => ['required', 'exists:modules,id'],
            'cc1' => ['nullable', 'numeric', 'min:0', 'max:20'],
            'cc2' => ['nullable', 'numeric', 'min:0', 'max:20'],
            'examen' => ['nullable', 'numeric', 'min:0', 'max:20'],
            'session' => ['required', 'string', 'max:50'],
            'annee_scolaire' => ['required', 'string', 'max:20'],
        ];
    }
}
