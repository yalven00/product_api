<?php


use App\Http\Controllers\Api\ProductController;
use Illuminate\Support\Facades\Route;

Route::prefix('api')->group(function () {
    Route::get('/products', [ProductController::class, 'index']);

    Route::get('/products/filters', function () {
        return response()->json([
            'sort_options' => [
                ['value' => 'newest', 'label' => 'Новинки'],
                ['value' => 'price_asc', 'label' => 'Цена по возрастанию'],
                ['value' => 'price_desc', 'label' => 'Цена по убыванию'],
                ['value' => 'rating_desc', 'label' => 'По рейтингу'],
            ],
            'per_page_options' => [10, 15, 25, 50],
        ]);
    });
});

