<?php

namespace App\Http\Controllers;

use App\Services\SommeService;

class SommeController extends Controller
{
    public function __construct(
        protected SommeService $sommeService
    ) {}

    public function index(int $x, int $y)
    {
        return view('somme', [
            'x' => $x,
            'y' => $y,
            'resultat' => $this->sommeService->calculer($x, $y)
        ]);
    }
}
