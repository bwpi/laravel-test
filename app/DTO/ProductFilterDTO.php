<?php

namespace App\DTO;

class ProductFilterDTO
{
    public string $search;
    public float $priceTo;
    public float $priceFrom;
    public int $categoryId;
    public bool $inStock;
    public float $ratingFrom;
    public string $sort;
    public int $perPage;

    public function __construct(
        $search = '',
        $priceTo = 0,
        $priceFrom = 0,
        $categoryId = 0,
        $inStock = false,
        $ratingFrom = 0,
        $sort = 'newest',
        $perPage = 15
    )
    {
        $this->search = $search;
        $this->priceTo = $priceTo;
        $this->priceFrom = $priceFrom;
        $this->categoryId = $categoryId;
        $this->inStock = $inStock;
        $this->ratingFrom = $ratingFrom;
        $this->sort = $sort;
        $this->perPage = $perPage;
    }

    /**
     * Создаёт DTO из массива данных запроса
     */
    public static function fromArray(array $data): self
    {
        return new self(
            $data['q'] ?? '',
            isset($data['price_from']) ? (float)$data['price_from'] : 0,
            isset($data['price_to']) ? (float)$data['price_to'] : 0,
            isset($data['category_id']) ? (int)$data['category_id'] : 0,
            self::parseBoolean($data['in_stock'] ?? false),
            isset($data['rating_from']) ? (float)$data['rating_from'] : 0,
            $data['sort'] ?? 'newest',
            isset($data['per_page']) ? (int)$data['per_page'] : 15
        );
    }

    private static function parseBoolean(?string $value): ?bool
    {
        if ($value === null) {
            return false;
        }

        $trueValues = ['true', '1', 1, true];
        $falseValues = ['false', '0', 0, false];

        if (in_array($value, $trueValues, true)) {
            return true;
        }

        if (in_array($value, $falseValues, true)) {
            return false;
        }

        return false;
    }

    /**
     * Конвертирует DTO в ассоциативный массив
     * Ключи соответствуют параметрам запроса для удобства использования в пагинации
     */
    public function toArray(): array
    {
        $result = [];

        // Добавляем только не‑null значения
        if ($this->search !== null) {
            $result['q'] = $this->search;
        }

        if ($this->priceFrom !== null) {
            $result['price_from'] = $this->priceFrom;
        }

        if ($this->priceTo !== null) {
            $result['price_to'] = $this->priceTo;
        }

        if ($this->categoryId !== null) {
            $result['category_id'] = $this->categoryId;
        }

        if ($this->inStock !== null) {
            // Преобразуем boolean в строковые значения для URL
            $result['in_stock'] = $this->inStock ? 'true' : 'false';
        }

        if ($this->ratingFrom !== null) {
            $result['rating_from'] = $this->ratingFrom;
        }
        
        $result['sort'] = $this->sort;
        
        $result['per_page'] = $this->perPage;        

        return $result;
    }
}