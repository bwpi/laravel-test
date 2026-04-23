<?php

namespace App\Rules;

class PriceToRule
{
    protected $priceFrom;

    public function __construct($priceFrom = null)
    {
        $this->priceFrom = $priceFrom;
    }

    public function passes($attribute, $value): bool
    {
        if ($value === null) {
            return true;
        }

        return (float)$value >= $this->priceFrom;
    }

    public function message(): string
    {
        return 'Цена до не может быть меньше цены от.';
    }
}
