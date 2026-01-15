<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreListingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // TODO: Ajouter l'authentification si nécessaire
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // Identifiant du vendeur
            'sellerId' => [
                'required',
                'uuid',
                Rule::exists('users', 'id')->whereNull('deleted_at'),
            ],

            // Informations de base
            'title' => [
                'required',
                'string',
                'min:10',
                'max:255',
            ],
            'description' => [
                'nullable',
                'string',
                'max:5000',
            ],
            'price' => [
                'required',
                'numeric',
                'min:0',
                'max:999999999999.99',
            ],
            'currency' => [
                'nullable',
                'string',
                'size:3',
                'in:XOF,USD,EUR,GBP,NGN,GHS',
            ],

            // Spécifications (JSON flexible)
            'specs' => 'nullable|array',
            'specs.brand' => 'nullable|string|max:100',
            'specs.model' => 'nullable|string|max:100',
            'specs.year' => 'nullable|integer|min:1900|max:' . (date('Y') + 1),
            'specs.color' => 'nullable|string|max:50',
            'specs.transmission' => 'nullable|in:Automatique,Manuelle,Semi-automatique',
            'specs.fuel' => 'nullable|in:Essence,Diesel,Électrique,Hybride,GPL',
            'specs.doors' => 'nullable|integer|min:2|max:7',
            'specs.seats' => 'nullable|integer|min:1|max:50',
            'specs.fourWheelDrive' => 'nullable|boolean',

            // Détails du véhicule
            'km' => [
                'nullable',
                'integer',
                'min:0',
                'max:9999999',
            ],
            'vin' => [
                'nullable',
                'string',
                'min:11',
                'max:17',
                'regex:/^[A-HJ-NPR-Z0-9]{11,17}$/', // Format VIN standard
            ],

            // Images
            'images' => [
                'nullable',
                'array',
                'max:10', // Maximum 10 images
            ],
            'images.*' => [
                'string',
                'url',
                'max:500',
            ],

            // Localisation (obligatoire)
            'location' => 'required|array',
            'location.lat' => [
                'required',
                'numeric',
                'between:-90,90',
            ],
            'location.lon' => [
                'required',
                'numeric',
                'between:-180,180',
            ],
            'location.region' => [
                'required',
                'string',
                'max:100',
            ],
            'location.address' => [
                'nullable',
                'string',
                'max:255',
            ],

            // Statut et scoring
            'status' => [
                'nullable',
                'in:published,draft,sold',
            ],
            'nipa_score' => [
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
            'sellerId.required' => 'L\'identifiant du vendeur est obligatoire',
            'sellerId.uuid' => 'L\'identifiant du vendeur doit être un UUID valide',
            'sellerId.exists' => 'Le vendeur spécifié n\'existe pas',
            
            'title.required' => 'Le titre de l\'annonce est obligatoire',
            'title.min' => 'Le titre doit contenir au moins :min caractères',
            'title.max' => 'Le titre ne peut pas dépasser :max caractères',
            
            'price.required' => 'Le prix est obligatoire',
            'price.numeric' => 'Le prix doit être un nombre',
            'price.min' => 'Le prix ne peut pas être négatif',
            
            'location.required' => 'La localisation est obligatoire',
            'location.lat.required' => 'La latitude est obligatoire',
            'location.lon.required' => 'La longitude est obligatoire',
            'location.region.required' => 'La région est obligatoire',
            
            'km.integer' => 'Le kilométrage doit être un nombre entier',
            'km.min' => 'Le kilométrage ne peut pas être négatif',
            
            'images.max' => 'Vous ne pouvez pas ajouter plus de :max images',
            'images.*.url' => 'Chaque image doit être une URL valide',
            
            'status.in' => 'Le statut doit être : published, draft ou sold',
            'nipa_score.between' => 'Le score NIPA doit être entre :min et :max',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'sellerId' => 'identifiant du vendeur',
            'title' => 'titre',
            'price' => 'prix',
            'currency' => 'devise',
            'specs' => 'spécifications',
            'km' => 'kilométrage',
            'vin' => 'numéro VIN',
            'images' => 'images',
            'location' => 'localisation',
            'location.lat' => 'latitude',
            'location.lon' => 'longitude',
            'location.region' => 'région',
            'status' => 'statut',
            'nipa_score' => 'score NIPA',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Définir des valeurs par défaut si non fournies
        if (!$this->has('currency')) {
            $this->merge(['currency' => 'XOF']);
        }

        if (!$this->has('status')) {
            $this->merge(['status' => 'draft']);
        }
    }
}