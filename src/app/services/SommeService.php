<?php

namespace App\Services;

class SommeService
{
    public function calculer(int $x, int $y): int
    {
        return $x + $y;
    }
}