<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductFilterRequest;
use App\Services\ProductFilterService;

class ProductController extends Controller
{   

    private $productFilterService = null;

    public function __construct(ProductFilterService $productFilterService)
    {
        $this->productFilterService = $productFilterService;
    }

    /**
     * Handle the incoming request.
     */
    public function __invoke(ProductFilterRequest $request)
    {        
        //Сервис фильтрации и сортировки
        $products = $this->productFilterService->filterAndSort($request->validated());        

        return $products;
    }
}
