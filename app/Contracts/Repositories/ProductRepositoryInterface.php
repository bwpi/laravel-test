<?php

namespace App\Contracts\Repositories;

interface ProductRepositoryInterface
{
    public function applyFilters(array $filters);
}