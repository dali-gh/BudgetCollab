<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreBudgetRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'type' => 'required|in:individuel,partage',
            'periode' => 'required|in:mensuel,hebdomadaire,personnalise',
            'date_debut' => 'required|date',
            'date_fin' => 'nullable|date|after:date_debut',
            'plafond_global' => 'required|numeric|min:0',
            'icon' => 'nullable|string|max:50',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Le nom du budget est obligatoire.',
            'type.required' => 'Le type de budget est obligatoire.',
            'periode.required' => 'La période est obligatoire.',
            'date_debut.required' => 'La date de début est obligatoire.',
            'date_fin.after' => 'La date de fin doit être après la date de début.',
            'plafond_global.required' => 'Le plafond global est obligatoire.',
            'plafond_global.numeric' => 'Le plafond doit être un nombre.',
            'plafond_global.min' => 'Le plafond doit être positif.',
        ];
    }
}
