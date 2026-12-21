<?php

namespace App\Http\Controllers;
use App\services\SommeService;

class SommeController extends  Controller{

public function calculer(SommeService $somme){
    $x =4;
    $y = 7;
    $result = $somme->somme($x,$y);
    return view('somme', compact('x','y','result'));
}
}
