<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UpdateTransactionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::check() && $this->user()->can('update', $this->route('transaction'));
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'type' => 'required|in:revenu,depense',
            'montant' => 'required|numeric|min:0.01|max:999999.99',
            'description' => 'required|string|max:255',
            'comment' => 'nullable|string|max:1000',
            'date' => 'required|date|before_or_equal:today',
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->where(function ($query) {
                    $query->where('is_default', true)
                        ->orWhere('user_id', Auth::id());
                }),
            ],
            'budget_id' => [
                'nullable',
                Rule::exists('budgets', 'id')->where(function ($query) {
                    $query->where('user_id', Auth::id())
                        ->orWhereIn('id', function ($subquery) {
                            $subquery->select('budget_id')
                                ->from('budget_members')
                                ->where('user_id', Auth::id());
                        });
                }),
            ],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'type.required' => 'Le type de transaction est obligatoire.',
            'montant.required' => 'Le montant est obligatoire.',
            'montant.numeric' => 'Le montant doit être un nombre.',
            'montant.min' => 'Le montant doit être positif.',
            'description.required' => 'La description est obligatoire.',
            'date.required' => 'La date est obligatoire.',
            'date.before_or_equal' => 'La date ne peut pas être dans le futur.',
            'category_id.required' => 'La catégorie est obligatoire.',
            'category_id.exists' => 'La catégorie sélectionnée n\'existe pas.',
            'budget_id.exists' => 'Le budget sélectionné est inaccessible.',
        ];
    }
}
