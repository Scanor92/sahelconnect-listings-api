<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Table des annonces de véhicules avec support flexible pour l'évolution des champs
     */
    public function up(): void
    {
        Schema::create('listings', function (Blueprint $table) {
            // Identifiants
            $table->uuid('id')->primary();
            $table->uuid('sellerId');
            
            // Informations de base
            $table->string('title');
            $table->decimal('price', 15, 2);
            $table->string('currency', 3)->default('XOF');
            
            // Spécifications techniques (JSON flexible)
            $table->json('specs')->nullable()->comment('Spécifications techniques du véhicule (brand, model, year, etc.)');
            
            // Détails du véhicule
            $table->integer('km')->nullable()->comment('Kilométrage');
            $table->string('vin')->nullable()->comment('Vehicle Identification Number');
            
            // Images (tableau d'URLs)
            $table->json('images')->nullable()->comment('URLs des images du véhicule');
            
            // Localisation (JSON avec lat, lon, region, address)
            $table->json('location')->comment('Géolocalisation et adresse');
            
            // Statut et scoring
            $table->enum('status', ['published', 'draft', 'sold'])->default('draft');
            $table->integer('nipa_score')->nullable()->comment('Score de qualité de l\'annonce (0-100)');
            
            // Métadonnées
            $table->text('description')->nullable();
            $table->integer('views')->default(0)->comment('Nombre de vues');
            $table->timestamp('published_at')->nullable();
            
            // Timestamps standards
            $table->timestamps();
            $table->softDeletes();

            // Index pour optimiser les requêtes
            $table->index('sellerId');
            $table->index('status');
            $table->index('price');
            $table->index('created_at');
            $table->index('published_at');
            $table->index(['status', 'published_at']);
            
            // Index full-text pour la recherche
            $table->fullText(['title', 'description']);

            // Clé étrangère avec cascade delete
            $table->foreign('sellerId')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('listings');
    }
};
