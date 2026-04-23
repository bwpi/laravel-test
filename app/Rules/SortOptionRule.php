<?php

namespace App\Rules;

class SortOptionRule
{
    private array $allowedSortOptions = [
        'price_asc',
        'price_desc',
        'rating_desc',
        'newest'
    ];

    public function passes($attribute, $value): bool
    {
        return in_array($value, $this->allowedSortOptions);
    }

    public function message(): string
    {
        return 'Недопустимое значение сортировки. Допустимые: ' .
            implode(', ', $this->allowedSortOptions) . '.';
    }
}