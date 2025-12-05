<?php

namespace App\Http\Controllers;

use App\Models\Assinante;
use Illuminate\Http\Request;

class AssinantesController extends Controller
{
    public function index()
    {
        $assinantes = Assinante::with(['plano'])->get();
        return view('pages.assinantes.index')->with('assinantes', $assinantes);
    }
}
