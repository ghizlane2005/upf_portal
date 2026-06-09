<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAbsenceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isProfesseur() || $this->user()?->isEtudiant();
    }

    public function rules(): array
    {
        $rules = [
            'module_id' => ['required', 'exists:modules,id'],
            'date' => ['required', 'date'],
            'motif' => ['nullable', 'string', 'max:500'],
        ];

        if ($this->user()?->isProfesseur()) {
            $rules['user_id'] = ['required', 'exists:users,id'];
        }

        if ($this->user()?->isEtudiant()) {
            $rules['justificatif'] = ['nullable', 'file', 'max:5120', 'mimes:pdf,jpg,jpeg,png'];
        }

        return $rules;
    }
}
