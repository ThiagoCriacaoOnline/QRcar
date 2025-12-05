<?php

namespace App\Http\Controllers\FichaTecnica;

use App\Http\Controllers\Controller;
use App\Models\FichaTecnicaCarros;
use Illuminate\Http\Request;

class GerenciarCarrosController extends Controller
{
    public function index()
    {
        $fichas = FichaTecnicaCarros::all();
        return view('pages.gerenciamento.index', [
            "fichasCarro" => $fichas
        ]);
    }

    public function createForm(){
        return view("pages.planos.save", [
            'acao' => 'criar',
        ]);
    }
}
