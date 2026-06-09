<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreReservationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isProfesseur() || $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        return [
            'salle_id' => ['required', 'exists:salles,id'],
            'user_id' => ['nullable', 'exists:users,id'],
            'title' => ['required', 'string', 'max:255'],
            'start_at' => ['required', 'date', 'after:now'],
            'end_at' => ['required', 'date', 'after:start_at'],
            'purpose' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'start_at.after' => 'La date de début doit être dans le futur.',
            'end_at.after' => 'La date de fin doit être après la date de début.',
        ];
    }
}
