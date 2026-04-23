<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductFilterRequest;
use App\Services\ProductFilterService;
use Illuminate\Support\Facades\Validator;
// use Illuminate\Http\Request;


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

        return response()->json([
            'success' => true,
            'data' => $products
        ]);
    }
}
