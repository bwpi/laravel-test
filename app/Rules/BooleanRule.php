<?php

namespace App\Rules;

class BooleanRule
{
    public function passes($attribute, $value): bool
    {
        $validValues = ['true', 'false', '1', '0', true, false];
        return in_array($value, $validValues, true);
    }

    public function message(): string
    {
        return "Параметр :attribute должен быть boolean (true/false или 1/0).";
    }
}