<?php

namespace App\Services;

use App\Contracts\Repositories\ProductRepositoryInterface;
use App\DTO\ProductFilterDTO;

class ProductFilterService
{
    private $productRepository;

    public function __construct(ProductRepositoryInterface $productRepository)
    {
        $this->productRepository = $productRepository;
    }

    public function filterAndSort(ProductFilterDTO $filterDTO)
    {
        return $this->productRepository->applyFilters($filterDTO);
    }    
}
