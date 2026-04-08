<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class SelecaoController extends Controller
{
    public function index(): View
    {
        return view('selecao');
    }
}
