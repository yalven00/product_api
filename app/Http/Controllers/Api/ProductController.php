<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductSearchRequest;
use App\Repositories\ProductRepository;
use Illuminate\Http\JsonResponse;

class ProductController extends Controller
{
    public function __construct(
        private ProductRepository $productRepository
    ) {}

    public function index(ProductSearchRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $products = $this->productRepository->getFilteredProducts(
            filters: [
                'q' => $validated['q'] ?? null,
                'price_from' => $validated['price_from'] ?? null,
                'price_to' => $validated['price_to'] ?? null,
                'category_id' => $validated['category_id'] ?? null,
                'in_stock' => $validated['in_stock'] ?? null,
                'rating_from' => $validated['rating_from'] ?? null,
            ],
            sort: $validated['sort'] ?? 'newest',
            perPage: $validated['per_page'] ?? 15
        );

        return response()->json([
            'success' => true,
            'data' => $products->items(),
            'meta' => [
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
                'per_page' => $products->perPage(),
                'total' => $products->total(),
                'has_more_pages' => $products->hasMorePages(),
            ],
            'filters' => $validated,
        ]);
    }

    
    private function getPaginationMeta($paginator): array
    {
        return [
            'current_page' => $paginator->currentPage(),
            'last_page' => $paginator->lastPage(),
            'per_page' => $paginator->perPage(),
            'total' => $paginator->total(),
            'from' => $paginator->firstItem(),
            'to' => $paginator->lastItem(),
            'links' => $paginator->linkCollection()->toArray(),
        ];
    }
}