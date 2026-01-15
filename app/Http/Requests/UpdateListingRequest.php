<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateListingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // TODO: Vérifier que l'utilisateur peut modifier cette annonce
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // Identifiant du vendeur (optionnel en mise à jour)
            'sellerId' => [
                'sometimes',
                'uuid',
                Rule::exists('users', 'id')->whereNull('deleted_at'),
            ],

            // Informations de base
            'title' => [
                'sometimes',
                'string',
                'min:10',
                'max:255',
            ],
            'description' => [
                'sometimes',
                'nullable',
                'string',
                'max:5000',
            ],
            'price' => [
                'sometimes',
                'numeric',
                'min:0',
                'max:999999999999.99',
            ],
            'currency' => [
                'sometimes',
                'string',
                'size:3',
                'in:XOF,USD,EUR,GBP,NGN,GHS',
            ],

            // Spécifications
            'specs' => 'sometimes|nullable|array',
            'specs.brand' => 'sometimes|nullable|string|max:100',
            'specs.model' => 'sometimes|nullable|string|max:100',
            'specs.year' => 'sometimes|nullable|integer|min:1900|max:' . (date('Y') + 1),
            'specs.color' => 'sometimes|nullable|string|max:50',
            'specs.transmission' => 'sometimes|nullable|in:Automatique,Manuelle,Semi-automatique',
            'specs.fuel' => 'sometimes|nullable|in:Essence,Diesel,Électrique,Hybride,GPL',
            'specs.doors' => 'sometimes|nullable|integer|min:2|max:7',
            'specs.seats' => 'sometimes|nullable|integer|min:1|max:50',
            'specs.fourWheelDrive' => 'sometimes|nullable|boolean',

            // Détails du véhicule
            'km' => [
                'sometimes',
                'nullable',
                'integer',
                'min:0',
                'max:9999999',
            ],
            'vin' => [
                'sometimes',
                'nullable',
                'string',
                'min:11',
                'max:17',
                'regex:/^[A-HJ-NPR-Z0-9]{11,17}$/',
            ],

            // Images
            'images' => [
                'sometimes',
                'nullable',
                'array',
                'max:10',
            ],
            'images.*' => [
                'string',
                'url',
                'max:500',
            ],

            // Localisation
            'location' => 'sometimes|array',
            'location.lat' => [
                'sometimes',
                'numeric',
                'between:-90,90',
            ],
            'location.lon' => [
                'sometimes',
                'numeric',
                'between:-180,180',
            ],
            'location.region' => [
                'sometimes',
                'string',
                'max:100',
            ],
            'location.address' => [
                'sometimes',
                'nullable',
                'string',
                'max:255',
            ],

            // Statut et scoring
            'status' => [
                'sometimes',
                'in:published,draft,sold',
            ],
            'nipa_score' => [
                'sometimes',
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
            'sellerId.uuid' => 'L\'identifiant du vendeur doit être un UUID valide',
            'sellerId.exists' => 'Le vendeur spécifié n\'existe pas',
            
            'title.min' => 'Le titre doit contenir au moins :min caractères',
            'title.max' => 'Le titre ne peut pas dépasser :max caractères',
            
            'price.numeric' => 'Le prix doit être un nombre',
            'price.min' => 'Le prix ne peut pas être négatif',
            
            'location.lat.between' => 'La latitude doit être entre -90 et 90',
            'location.lon.between' => 'La longitude doit être entre -180 et 180',
            
            'km.integer' => 'Le kilométrage doit être un nombre entier',
            'km.min' => 'Le kilométrage ne peut pas être négatif',
            
            'images.max' => 'Vous ne pouvez pas ajouter plus de :max images',
            'images.*.url' => 'Chaque image doit être une URL valide',
            
            'status.in' => 'Le statut doit être : published, draft ou sold',
            'nipa_score.between' => 'Le score NIPA doit être entre :min et :max',
        ];
    }
}