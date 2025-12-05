<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MainController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $image = $user->profile_picture ? $user->profile_picture : 'img_padrao.jpg';

        return view('Dashboard.home', compact('user', 'image'));
    }
}
