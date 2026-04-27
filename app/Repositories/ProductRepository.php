<?php

namespace App\Repositories;

use App\Contracts\Repositories\ProductRepositoryInterface;
use App\DTO\ProductFilterDTO;
use App\Models\Category;
use App\Models\Product;

class ProductRepository implements ProductRepositoryInterface
{
    // Допустимые значения параметра sort
    private array $allowedSortOptions = [
        'price_asc',
        'price_desc',
        'rating_desc',
        'newest'
    ];

    // Значение сортировки по умолчанию
    private string $defaultSortOption = 'newest';

    public function applyFilters(ProductFilterDTO $filterDTO)
    {
        $query = Product::query();        

        $this->applySearchFilter($query, $filterDTO->search);
        $this->applyPriceFilter($query, $filterDTO->priceFrom, $filterDTO->priceTo);
        $this->applyCategoryFilter($query, $filterDTO->categoryId);
        $this->applyStockFilter($query, $filterDTO->inStock);
        $this->applyRatingFilter($query, $filterDTO->ratingFrom);
        $this->applySorting($query, $filterDTO->sort ?? $this->defaultSortOption);

        /**
         * Сортировка
         */
        $this->applySorting($query, $filterDTO->sort ?? $this->defaultSortOption);

        // Количество записей на странице
        $perPage = $filterDTO->perPage ?? 15;

        /**
         * Пагинация
         */
        return $query->paginate($perPage)->appends($filterDTO->toArray());
    }

    private function applySearchFilter($query, ?string $search): void
    {
        if ($search) {
            $query->where('name', 'like', '%' . $search . '%');
        }
    }

    private function applyPriceFilter($query, ?float $from, ?float $to): void
    {
        if ($from) {
            $query->where('price', '>=', $from);
        }
        if ($to) {
            $query->where('price', '<=', $to);
        }
    }

    private function applyCategoryFilter($query, ?int $categoryId): void
    {
        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }
    }

    private function applyStockFilter($query, ?string $inStock): void
    {
        if ($inStock !== null) {
            $inStockBool = filter_var($inStock, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            if ($inStockBool !== null) {
                $query->where('in_stock', $inStockBool);
            }
        }
    }

    private function applyRatingFilter($query, ?float $ratingFrom): void
    {
        if ($ratingFrom) {
            $query->where('rating', '>=', $ratingFrom);
        }
    }

    private function applySorting($query, string $sortOption): void
    {
        if (!in_array($sortOption, $this->allowedSortOptions)) {
            $sortOption = $this->defaultSortOption;
        }

        switch ($sortOption) {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'rating_desc':
                $query->orderBy('rating', 'desc')->orderBy('price', 'asc');
                break;
            case 'newest':
                $query->orderBy('created_at', 'desc');
                break;
        }
    }
}
