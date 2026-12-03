<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validação para EDITAR uma atividade (RF03).
 * Diferença em relação ao Store: ignoramos o próprio ID na regra unique.
 */
class UpdateActivityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('title')) {
            $this->merge(['title' => trim((string) $this->input('title'))]);
        }
    }

    public function rules(): array
    {
        // Obtém o ID da atividade que está a ser editada a partir da rota.
        $activityId = $this->route('activity')->id;

        return [
            'title'       => [
                'required', 'string', 'max:80', 'regex:/\S/',
                Rule::unique('activities', 'title')
                    ->ignore($activityId) // Ignora a própria atividade na verificação de duplicados.
                    ->where(function ($query) {
                        return $query->where('date', $this->input('date'));
                    }),
            ],
            'description' => ['required', 'string'],
            'date'        => ['required', 'date_format:Y-m-d'],
            'status'      => ['required', 'in:pendente,concluida'],
            'priority'    => ['required', 'in:baixa,media,alta'],
            'location'    => ['nullable', 'string', 'max:100'],
            'responsible' => ['nullable', 'string', 'max:100'],
            'category_id' => ['nullable', 'exists:categories,id'],
        ];
    }

    public function messages(): array
    {
        // As mensagens são as mesmas da criação (DRY = Don't Repeat Yourself).
        return (new StoreActivityRequest())->messages();
    }
}