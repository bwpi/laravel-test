<?php

namespace App\Http\Controllers\Api;

use App\DTO\ProductFilterDTO;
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
        // Создаём DTO из валидированных данных запроса
        $filterDTO = ProductFilterDTO::fromArray($request->validated());
        //Сервис фильтрации и сортировки
        $products = $this->productFilterService->filterAndSort($filterDTO);        

        return response()->json([
            'success' => true,
            'data' => $products
        ]);
    }
}
