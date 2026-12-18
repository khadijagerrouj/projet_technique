<?php

namespace App\Http\Controllers;

use App\Services\CalculatriceService;

class SommeController extends Controller
{
    public function __construct(
        private CalculatriceService $calculatrice
    ) {}

    public function calculer($x, $y)
    {
        $somme = $this->calculatrice->somme($x, $y);

        return view('somme', [
            'x' => $x,
            'y' => $y,
            'somme' => $somme
        ]);
    }
}
