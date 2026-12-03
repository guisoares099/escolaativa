<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validação para CRIAR uma atividade (RF01).
 * RV01 a RV06 implementados aqui.
 */
class StoreActivityRequest extends FormRequest
{
    /**
     * Todos os utilizadores podem criar atividades nesta app escolar.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * RV02: Título não pode ter só espaços.
     * Limpamos os espaços antes de validar (trim).
     */
    protected function prepareForValidation(): void
    {
        if ($this->has('title')) {
            $this->merge(['title' => trim((string) $this->input('title'))]);
        }
    }

    /**
     * Regras de validação do servidor.
     */
    public function rules(): array
    {
        return [
            // RV01 e RV02: obrigatório, string, máximo 80, sem ser só espaços.
            'title'       => ['required', 'string', 'max:80', 'regex:/\S/'],

            'description' => ['required', 'string'],

            // RV03: data válida e obrigatória.
            'date'        => ['required', 'date_format:Y-m-d'],

            'status'      => ['required', 'in:pendente,concluida'],
            'priority'    => ['required', 'in:baixa,media,alta'],

            'location'    => ['nullable', 'string', 'max:100'],
            'responsible' => ['nullable', 'string', 'max:100'],

            // A categoria tem de existir na tabela categories.
            'category_id' => ['nullable', 'exists:categories,id'],

            // RV05: Aviso de duplicado (mesmo título e mesma data).
            // O where() junta a verificação da data à verificação do título único.
            'title' => [
                'required', 'string', 'max:80', 'regex:/\S/',
                Rule::unique('activities', 'title')->where(function ($query) {
                    return $query->where('date', $this->input('date'));
                }),
            ],
        ];
    }

    /**
     * Mensagens de erro em português (RV06).
     * Sem isto, o Laravel mostra mensagens em inglês.
     */
    public function messages(): array
    {
        return [
            'title.required'      => 'O título é obrigatório.',
            'title.string'        => 'O título deve ser um texto.',
            'title.max'           => 'O título não pode exceder 80 caracteres.',
            'title.regex'         => 'O título não pode conter apenas espaços.',
            'title.unique'        => 'Já existe uma atividade com este título e esta data (RV05).',

            'description.required' => 'A descrição é obrigatória.',

            'date.required'       => 'A data é obrigatória.',
            'date.date_format'    => 'A data deve ser válida (formato AAAA-MM-DD).',

            'status.required'     => 'O estado é obrigatório.',
            'status.in'           => 'O estado escolhido é inválido.',

            'priority.required'   => 'A prioridade é obrigatória.',
            'priority.in'         => 'A prioridade escolhida é inválida.',

            'location.max'        => 'A localização não pode exceder 100 caracteres.',
            'responsible.max'     => 'O responsável não pode exceder 100 caracteres.',

            'category_id.exists'  => 'A categoria selecionada não existe.',
        ];
    }
}