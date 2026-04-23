<?php

namespace App\Services;

use App\Contracts\Repositories\ProductRepositoryInterface;

class ProductFilterService
{
    private $productRepository;

    public function __construct(ProductRepositoryInterface $productRepository)
    {
        $this->productRepository = $productRepository;
    }

    public function filterAndSort(array $filters)
    {
        return $this->productRepository->applyFilters($filters);
    }    
}
