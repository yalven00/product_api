<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'price',
        'category_id',
        'in_stock',
        'rating',
        'description',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'in_stock' => 'boolean',
        'rating' => 'float',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }


    public function scopeSearch($query, string $search = null)
    {
        if (!$search) {
            return $query;
        }

        $driver = config('database.default');
        
        if ($driver === 'mysql') {
            return $query->whereRaw('MATCH(name, description) AGAINST(? IN BOOLEAN MODE)', [$search . '*']);
        } elseif ($driver === 'pgsql') {
            return $query->whereRaw("to_tsvector('english', name || ' ' || COALESCE(description, '')) @@ plainto_tsquery('english', ?)", [$search]);
        } else {
            return $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%");
            });
        }
    }


    public function scopePriceRange($query, float $from = null, float $to = null)
    {
        if ($from) {
            $query->where('price', '>=', $from);
        }
        
        if ($to) {
            $query->where('price', '<=', $to);
        }
        
        return $query;
    }


    public function scopeInStock($query, bool $inStock = null)
    {
        if (!is_null($inStock)) {
            $query->where('in_stock', $inStock);
        }
        
        return $query;
    }


    public function scopeRatingFrom($query, float $rating = null)
    {
        if ($rating) {
            $query->where('rating', '>=', $rating);
        }
        
        return $query;
    }

    public function scopeByCategory($query, int $categoryId = null)
    {
        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }
        
        return $query;
    }
}