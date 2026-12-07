<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CriarRequisicaoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // qualquer usuário autenticado pode solicitar
    }

    public function rules(): array
    {
        return [
            'solicitante_nome'   => ['required', 'string', 'max:120'],
            'matricula'          => ['required', 'string', 'max:20'],
            'solicitante_email'  => ['required', 'email', 'max:120'],
            'area'               => ['required', 'in:tecnica,producao'],
            'equipe'             => ['required', Rule::in([
                'Produção',
                'Administração',
                'Secretaria Teatral',
                'Camarim',
                'Palco',
                'Luz',
                'Som',
                'Iluminação',
                'Cenografia',
                'Audiovisual',
            ])],
            'tipo'               => ['required', 'in:item,servico'],
            'item_servico'       => ['required', 'string', 'max:255'],
            'quantidade'         => ['required', 'integer', 'min:1', 'max:9999'],
            'referencia_link'    => ['nullable', 'url', 'max:255'],
            'arquivo_referencia' => ['nullable', 'file', 'max:10240',
                'mimes:pdf,jpg,jpeg,png,docx,xlsx'],
        ];
    }
}
