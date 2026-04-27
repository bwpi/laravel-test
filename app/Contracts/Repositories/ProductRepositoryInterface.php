<?php

namespace App\Contracts\Repositories;

use App\DTO\ProductFilterDTO;

interface ProductRepositoryInterface
{
    public function applyFilters(ProductFilterDTO $filterDTO);
}