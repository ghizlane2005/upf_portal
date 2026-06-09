<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEmploiDuTempsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        return [
            'module_id' => ['sometimes', 'exists:modules,id'],
            'groupe_id' => ['nullable', 'exists:groupes,id'],
            'salle_id' => ['sometimes', 'exists:salles,id'],
            'professeur_id' => ['sometimes', 'exists:users,id'],
            'day_of_week' => ['sometimes', 'integer', 'between:1,7'],
            'start_time' => ['sometimes', 'date_format:H:i'],
            'end_time' => ['sometimes', 'date_format:H:i'],
            'type' => ['sometimes', Rule::in(['cours', 'td', 'tp'])],
            'annee_scolaire' => ['sometimes', 'string', 'max:20'],
        ];
    }
}
