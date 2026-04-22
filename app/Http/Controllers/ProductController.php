<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\ProductFilterService;
use Illuminate\Http\Request;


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
    public function __invoke(Request $request)
    {
        //Сервис фильтрации и сортировки
        $products = $this->productFilterService->filterAndSort($request);        

        return $products;
    }
}
