<?php

namespace App\Repositories;

use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class ProductRepository
{
    public function getFilteredProducts(array $filters, string $sort = 'newest', int $perPage = 15): LengthAwarePaginator
    {
        $query = Product::with('category')
            ->search($filters['q'] ?? null)
            ->priceRange($filters['price_from'] ?? null, $filters['price_to'] ?? null)
            ->byCategory($filters['category_id'] ?? null)
            ->inStock($filters['in_stock'] ?? null)
            ->ratingFrom($filters['rating_from'] ?? null);

        $query = $this->applySorting($query, $sort);

        return $query->paginate($perPage);
    }

    protected function applySorting($query, string $sort)
    {
        switch ($sort) {
            case 'price_asc':
                return $query->orderBy('price', 'asc');
            case 'price_desc':
                return $query->orderBy('price', 'desc');
            case 'rating_desc':
                return $query->orderBy('rating', 'desc');
            case 'newest':
            default:
                return $query->orderBy('created_at', 'desc');
        }
    }

}