<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveCarteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'french' => ['required', 'string', 'max:500'],
            'italian' => ['required', 'string', 'max:500'],
            'difficulty' => ['required', Rule::in(['easy', 'hard'])],
            'unknown' => ['required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'french.required' => 'Saisissez le mot ou l’expression en français.',
            'italian.required' => 'Saisissez la traduction en italien.',
            'french.max' => 'Le texte français est limité à 500 caractères.',
            'italian.max' => 'Le texte italien est limité à 500 caractères.',
            'difficulty.in' => 'Choisissez une difficulté proposée.',
        ];
    }
}
