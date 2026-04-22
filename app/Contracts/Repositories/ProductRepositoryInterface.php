<?php

namespace App\Contracts\Repositories;

use Illuminate\Http\Request;

interface ProductRepositoryInterface
{
    public function applyFilters(Request $request);
}