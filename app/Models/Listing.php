<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Listing extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    /**
     * Indique que la clé primaire n'est pas auto-incrémentée
     */
    public $incrementing = false;

    /**
     * Le type de la clé primaire
     */
    protected $keyType = 'string';

    /**
     * Les attributs qui sont mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'id',
        'sellerId',
        'title',
        'price',
        'currency',
        'specs',
        'km',
        'vin',
        'images',
        'location',
        'status',
        'nipa_score',
        'description',
        'views',
        'published_at',
    ];

    /**
     * Les attributs qui doivent être castés.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'price' => 'decimal:2',
        'km' => 'integer',
        'specs' => 'array',
        'images' => 'array',
        'location' => 'array',
        'nipa_score' => 'integer',
        'views' => 'integer',
        'published_at' => 'datetime',
    ];

    /**
     * Les attributs par défaut
     *
     * @var array
     */
    protected $attributes = [
        'currency' => 'XOF',
        'status' => 'draft',
        'views' => 0,
    ];

    /**
     * Attributs à ajouter lors de la sérialisation
     *
     * @var array
     */
    protected $appends = ['formatted_price', 'image_urls'];

    /**
     * Boot du modèle
     */
    protected static function boot()
    {
        parent::boot();

        // Publier automatiquement la date lors du changement de statut
        static::saving(function ($listing) {
            if ($listing->status === 'published' && !$listing->published_at) {
                $listing->published_at = now();
            }
        });
    }

    /**
     * Relation avec le vendeur (User)
     */
    public function seller()
    {
        return $this->belongsTo(User::class, 'sellerId');
    }

    /**
     * Scope pour filtrer les annonces publiées
     */
    public function scopePublished($query)
    {
        return $query->where('status', 'published')
                    ->whereNotNull('published_at');
    }

    /**
     * Scope pour filtrer les brouillons
     */
    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    /**
     * Scope pour filtrer les annonces vendues
     */
    public function scopeSold($query)
    {
        return $query->where('status', 'sold');
    }

    /**
     * Scope pour filtrer par région
     */
    public function scopeByRegion($query, string $region)
    {
        return $query->whereJsonContains('location->region', $region);
    }

    /**
     * Scope pour filtrer par fourchette de prix
     */
    public function scopeByPriceRange($query, $min, $max)
    {
        return $query->whereBetween('price', [$min, $max]);
    }

    /**
     * Scope pour recherche full-text
     */
    public function scopeSearch($query, string $term)
    {
        return $query->whereRaw(
            'MATCH(title, description) AGAINST(? IN NATURAL LANGUAGE MODE)',
            [$term]
        )->orWhere('title', 'like', "%{$term}%");
    }

    /**
     * Scope pour filtrer par vendeur
     */
    public function scopeBySeller($query, string $sellerId)
    {
        return $query->where('sellerId', $sellerId);
    }

    /**
     * Scope pour les annonces récentes
     */
    public function scopeRecent($query, int $days = 7)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    /**
     * Scope pour trier par popularité (vues)
     */
    public function scopePopular($query)
    {
        return $query->orderBy('views', 'desc');
    }

    /**
     * Scope pour filtrer par score NIPA minimum
     */
    public function scopeMinScore($query, int $score)
    {
        return $query->where('nipa_score', '>=', $score);
    }

    /**
     * Incrémenter le compteur de vues
     */
    public function incrementViews(): void
    {
        $this->increment('views');
    }

    /**
     * Obtenir le prix formaté
     */
    public function getFormattedPriceAttribute(): string
    {
        return number_format($this->price, 0, ',', ' ') . ' ' . $this->currency;
    }

    /**
     * Obtenir les URLs complètes des images
     */
    public function getImageUrlsAttribute(): array
    {
        if (!$this->images) {
            return [];
        }

        return array_map(function ($image) {
            // Si l'image est déjà une URL complète, la retourner telle quelle
            if (str_starts_with($image, 'http')) {
                return $image;
            }
            // Sinon, générer l'URL depuis le storage
            return Storage::url($image);
        }, $this->images);
    }

    /**
     * Obtenir la première image
     */
    public function getFirstImageAttribute(): ?string
    {
        return $this->image_urls[0] ?? null;
    }

    /**
     * Obtenir la localisation formatée
     */
    public function getLocationTextAttribute(): string
    {
        $location = $this->location;
        if (!$location) {
            return 'Non spécifiée';
        }

        $parts = [];
        if (isset($location['address'])) {
            $parts[] = $location['address'];
        }
        if (isset($location['region'])) {
            $parts[] = $location['region'];
        }

        return implode(', ', $parts);
    }

    /**
     * Vérifier si l'annonce est publiée
     */
    public function isPublished(): bool
    {
        return $this->status === 'published' && $this->published_at !== null;
    }

    /**
     * Vérifier si l'annonce est un brouillon
     */
    public function isDraft(): bool
    {
        return $this->status === 'draft';
    }

    /**
     * Vérifier si l'annonce est vendue
     */
    public function isSold(): bool
    {
        return $this->status === 'sold';
    }

    /**
     * Publier l'annonce
     */
    public function publish(): bool
    {
        $this->status = 'published';
        $this->published_at = now();
        return $this->save();
    }

    /**
     * Marquer comme vendue
     */
    public function markAsSold(): bool
    {
        $this->status = 'sold';
        return $this->save();
    }

    /**
     * Obtenir les spécifications principales
     */
    public function getMainSpecsAttribute(): array
    {
        $specs = $this->specs ?? [];
        $main = [];

        if (isset($specs['brand'])) $main['Marque'] = $specs['brand'];
        if (isset($specs['model'])) $main['Modèle'] = $specs['model'];
        if (isset($specs['year'])) $main['Année'] = $specs['year'];
        if ($this->km) $main['Kilométrage'] = number_format($this->km, 0, ',', ' ') . ' km';
        if (isset($specs['fuel'])) $main['Carburant'] = $specs['fuel'];
        if (isset($specs['transmission'])) $main['Transmission'] = $specs['transmission'];

        return $main;
    }
}