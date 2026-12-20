<?php

namespace App\Http\Controllers;

use App\Services\SommeService;

class SommeController extends Controller
{
    protected SommeService $sommeService;

    public function __construct(SommeService $sommeService)
    {
        $this->sommeService = $sommeService;
    }

    public function index(int $x, int $y)
    {
        $resultat = $this->sommeService->calculer($x, $y);

        return view('somme', [
            'x' => $x,
            'y' => $y,
            'resultat' => $resultat
        ]);
    }
}
