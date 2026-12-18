<?php

namespace App\Http\Controllers;

class SommeController extends Controller
{
    public function calculer($x, $y)
    {
        $somme = $x + $y;

        return view('somme', [
            'x' => $x,
            'y' => $y,
            'somme' => $somme
        ]);
    }
}