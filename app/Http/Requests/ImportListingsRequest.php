<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ImportListingsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // TODO: Vérifier que l'utilisateur est un dealer ou admin
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'listings' => [
                'required',
                'array',
                'min:1',
                'max:100', // Maximum 100 annonces par import
            ],

            // Validation pour chaque annonce
            'listings.*.sellerId' => [
                'required',
                'uuid',
                Rule::exists('users', 'id')->whereNull('deleted_at'),
            ],
            'listings.*.title' => [
                'required',
                'string',
                'min:10',
                'max:255',
            ],
            'listings.*.description' => [
                'nullable',
                'string',
                'max:5000',
            ],
            'listings.*.price' => [
                'required',
                'numeric',
                'min:0',
            ],
            'listings.*.currency' => [
                'nullable',
                'string',
                'size:3',
            ],
            'listings.*.specs' => 'nullable|array',
            'listings.*.km' => [
                'nullable',
                'integer',
                'min:0',
            ],
            'listings.*.vin' => [
                'nullable',
                'string',
                'min:11',
                'max:17',
            ],
            'listings.*.images' => [
                'nullable',
                'array',
                'max:10',
            ],
            'listings.*.images.*' => [
                'string',
                'url',
            ],
            'listings.*.location' => 'required|array',
            'listings.*.location.lat' => [
                'required',
                'numeric',
                'between:-90,90',
            ],
            'listings.*.location.lon' => [
                'required',
                'numeric',
                'between:-180,180',
            ],
            'listings.*.location.region' => [
                'required',
                'string',
            ],
            'listings.*.status' => [
                'nullable',
                'in:published,draft,sold',
            ],
            'listings.*.nipa_score' => [
                'nullable',
                'integer',
                'min:0',
                'max:100',
            ],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'listings.required' => 'Le tableau des annonces est obligatoire',
            'listings.array' => 'Les annonces doivent être sous forme de tableau',
            'listings.min' => 'Au moins une annonce est requise',
            'listings.max' => 'Maximum :max annonces par import',
            
            'listings.*.sellerId.required' => 'L\'identifiant du vendeur est obligatoire pour chaque annonce',
            'listings.*.sellerId.uuid' => 'L\'identifiant du vendeur doit être un UUID valide',
            'listings.*.sellerId.exists' => 'Un des vendeurs spécifiés n\'existe pas',
            
            'listings.*.title.required' => 'Le titre est obligatoire pour chaque annonce',
            'listings.*.title.min' => 'Le titre doit contenir au moins :min caractères',
            
            'listings.*.price.required' => 'Le prix est obligatoire pour chaque annonce',
            'listings.*.price.numeric' => 'Le prix doit être un nombre',
            
            'listings.*.location.required' => 'La localisation est obligatoire pour chaque annonce',
            'listings.*.location.lat.required' => 'La latitude est obligatoire',
            'listings.*.location.lon.required' => 'La longitude est obligatoire',
            'listings.*.location.region.required' => 'La région est obligatoire',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Ajouter des valeurs par défaut pour chaque annonce
        $listings = $this->input('listings', []);
        
        foreach ($listings as $index => $listing) {
            if (!isset($listing['currency'])) {
                $listings[$index]['currency'] = 'XOF';
            }
            
            if (!isset($listing['status'])) {
                $listings[$index]['status'] = 'draft';
            }
        }
        
        $this->merge(['listings' => $listings]);
    }
}