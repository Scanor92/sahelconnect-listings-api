<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreListingRequest;
use App\Http\Requests\UpdateListingRequest;
use App\Http\Requests\ImportListingsRequest;
use App\Http\Resources\ListingResource;
use App\Models\Listing;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class ListingController extends Controller
{
    /**
     * Display a listing of the resource.
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $query = Listing::query()->with('seller:id,name,email');

        // Filtrage par statut
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filtrage par région
        if ($request->has('region')) {
            $query->byRegion($request->region);
        }

        // Filtrage par fourchette de prix
        if ($request->has('min_price') && $request->has('max_price')) {
            $query->byPriceRange($request->min_price, $request->max_price);
        } elseif ($request->has('min_price')) {
            $query->where('price', '>=', $request->min_price);
        } elseif ($request->has('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        // Filtrage par vendeur
        if ($request->has('sellerId')) {
            $query->bySeller($request->sellerId);
        }

        // Filtrage par score NIPA minimum
        if ($request->has('min_score')) {
            $query->minScore($request->min_score);
        }

        // Filtrage par kilométrage
        if ($request->has('max_km')) {
            $query->where('km', '<=', $request->max_km);
        }

        // Recherche full-text
        if ($request->has('q') && !empty($request->q)) {
            $query->search($request->q);
        }

        // Tri
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        
        $allowedSorts = ['created_at', 'price', 'views', 'nipa_score', 'published_at', 'km'];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortOrder);
        }

        // Pagination
        $perPage = min($request->get('per_page', 15), 100); // Maximum 100 par page
        $listings = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => ListingResource::collection($listings),
            'meta' => [
                'current_page' => $listings->currentPage(),
                'from' => $listings->firstItem(),
                'last_page' => $listings->lastPage(),
                'per_page' => $listings->perPage(),
                'to' => $listings->lastItem(),
                'total' => $listings->total(),
            ],
            'links' => [
                'first' => $listings->url(1),
                'last' => $listings->url($listings->lastPage()),
                'prev' => $listings->previousPageUrl(),
                'next' => $listings->nextPageUrl(),
            ],
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     * 
     * @param StoreListingRequest $request
     * @return JsonResponse
     */
    public function store(StoreListingRequest $request): JsonResponse
    {
        try {
            DB::beginTransaction();

            $listing = Listing::create([
                'id' => Str::uuid(),
                ...$request->validated(),
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Annonce créée avec succès',
                'data' => new ListingResource($listing->load('seller')),
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création de l\'annonce',
                'error' => config('app.debug') ? $e->getMessage() : 'Une erreur est survenue',
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     * 
     * @param string $id
     * @return JsonResponse
     */
    public function show(string $id): JsonResponse
    {
        try {
            $listing = Listing::with('seller:id,name,email,phone')->findOrFail($id);
            
            // Incrémenter les vues
            $listing->incrementViews();

            return response()->json([
                'success' => true,
                'data' => new ListingResource($listing),
            ], 200);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Annonce non trouvée',
            ], 404);
        }
    }

    /**
     * Update the specified resource in storage.
     * 
     * @param UpdateListingRequest $request
     * @param string $id
     * @return JsonResponse
     */
    public function update(UpdateListingRequest $request, string $id): JsonResponse
    {
        try {
            $listing = Listing::findOrFail($id);

            DB::beginTransaction();

            $listing->update($request->validated());

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Annonce mise à jour avec succès',
                'data' => new ListingResource($listing->fresh('seller')),
            ], 200);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Annonce non trouvée',
            ], 404);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour de l\'annonce',
                'error' => config('app.debug') ? $e->getMessage() : 'Une erreur est survenue',
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     * 
     * @param string $id
     * @return JsonResponse
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            $listing = Listing::findOrFail($id);
            $listing->delete();

            return response()->json([
                'success' => true,
                'message' => 'Annonce supprimée avec succès',
            ], 200);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Annonce non trouvée',
            ], 404);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression de l\'annonce',
                'error' => config('app.debug') ? $e->getMessage() : 'Une erreur est survenue',
            ], 500);
        }
    }

    /**
     * Import multiple listings at once (for dealers)
     * 
     * @param ImportListingsRequest $request
     * @return JsonResponse
     */
    public function import(ImportListingsRequest $request): JsonResponse
    {
        $imported = [];
        $errors = [];

        DB::beginTransaction();

        try {
            foreach ($request->validated()['listings'] as $index => $listingData) {
                try {
                    $listing = Listing::create([
                        'id' => Str::uuid(),
                        ...$listingData,
                    ]);
                    
                    $imported[] = $listing;

                } catch (\Exception $e) {
                    $errors[] = [
                        'index' => $index,
                        'data' => $listingData['title'] ?? 'Sans titre',
                        'error' => $e->getMessage(),
                    ];
                }
            }

            DB::commit();

            $statusCode = empty($errors) ? 201 : 207; // 207 Multi-Status si erreurs partielles

            return response()->json([
                'success' => empty($errors),
                'message' => 'Import terminé',
                'summary' => [
                    'total' => count($request->input('listings')),
                    'imported' => count($imported),
                    'failed' => count($errors),
                ],
                'data' => ListingResource::collection(collect($imported)),
                'errors' => $errors,
            ], $statusCode);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'import des annonces',
                'error' => config('app.debug') ? $e->getMessage() : 'Une erreur est survenue',
            ], 500);
        }
    }

    /**
     * Get listings by seller
     * 
     * @param string $sellerId
     * @param Request $request
     * @return JsonResponse
     */
    public function bySeller(string $sellerId, Request $request): JsonResponse
    {
        $perPage = min($request->get('per_page', 15), 100);
        
        $listings = Listing::with('seller:id,name,email')
            ->bySeller($sellerId)
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => ListingResource::collection($listings),
            'meta' => [
                'total' => $listings->total(),
                'per_page' => $listings->perPage(),
                'current_page' => $listings->currentPage(),
                'last_page' => $listings->lastPage(),
            ],
        ], 200);
    }

    /**
     * Search listings
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function search(Request $request): JsonResponse
    {
        $request->validate([
            'q' => 'required|string|min:2',
        ]);

        $perPage = min($request->get('per_page', 15), 100);

        $listings = Listing::with('seller:id,name,email')
            ->search($request->q)
            ->published()
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);

        return response()->json([
            'success' => true,
            'query' => $request->q,
            'data' => ListingResource::collection($listings),
            'meta' => [
                'total' => $listings->total(),
                'per_page' => $listings->perPage(),
                'current_page' => $listings->currentPage(),
            ],
        ], 200);
    }

    /**
     * Get statistics
     * 
     * @return JsonResponse
     */
    public function statistics(): JsonResponse
    {
        $stats = [
            'total' => Listing::count(),
            'published' => Listing::published()->count(),
            'draft' => Listing::draft()->count(),
            'sold' => Listing::sold()->count(),
            'average_price' => Listing::avg('price'),
            'total_views' => Listing::sum('views'),
            'recent_listings' => Listing::recent(7)->count(),
        ];

        return response()->json([
            'success' => true,
            'data' => $stats,
        ], 200);
    }
}