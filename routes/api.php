<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ListingController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Route de santé
Route::get('/health', function () {
    return response()->json([
        'status' => 'healthy',
        'service' => 'SahelConnect Listings API',
        'version' => '1.0.0',
        'timestamp' => now()->toIso8601String(),
    ]);
});

// Route de documentation
Route::get('/docs', function () {
    return response()->json([
        'api' => 'SahelConnect Listings API',
        'version' => '1.0.0',
        'endpoints' => [
            'GET /api/listings' => 'Lister toutes les annonces',
            'POST /api/listings' => 'Créer une annonce',
            'GET /api/listings/{id}' => 'Afficher une annonce',
            'PUT /api/listings/{id}' => 'Mettre à jour une annonce',
            'DELETE /api/listings/{id}' => 'Supprimer une annonce',
            'POST /api/listings/import' => 'Import en masse',
            'GET /api/listings/seller/{sellerId}' => 'Annonces par vendeur',
            'GET /api/listings/search' => 'Rechercher',
            'GET /api/listings/statistics' => 'Statistiques',
        ],
    ]);
});

// Routes des annonces
Route::prefix('listings')->group(function () {
    
    // ⚠️ IMPORTANT : Routes spécifiques AVANT les routes dynamiques
    Route::get('/search', [ListingController::class, 'search']);
    Route::get('/statistics', [ListingController::class, 'statistics']);
    Route::post('/import', [ListingController::class, 'import']);
    Route::get('/seller/{sellerId}', [ListingController::class, 'bySeller']);
    
    // Routes CRUD standard (avec {id} dynamique)
    Route::get('/', [ListingController::class, 'index']);
    Route::post('/', [ListingController::class, 'store']);
    Route::get('/{id}', [ListingController::class, 'show']);
    Route::put('/{id}', [ListingController::class, 'update']);
    Route::patch('/{id}', [ListingController::class, 'update']);
    Route::delete('/{id}', [ListingController::class, 'destroy']);
});