<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEmploiDuTempsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        return [
            'module_id' => ['required', 'exists:modules,id'],
            'groupe_id' => ['nullable', 'exists:groupes,id'],
            'salle_id' => ['required', 'exists:salles,id'],
            'professeur_id' => ['required', 'exists:users,id'],
            'day_of_week' => ['required', 'integer', 'between:1,7'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'type' => ['required', Rule::in(['cours', 'td', 'tp'])],
            'annee_scolaire' => ['required', 'string', 'max:20'],
        ];
    }
}
