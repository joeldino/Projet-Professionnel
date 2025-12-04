<?php

namespace App\Http\Controllers;

use App\Models\Culture;

class HomeController extends Controller
{
    public function index()
    {
        $cultures = Culture::all(); // récupère toutes les cultures
        return view('welcome', compact('cultures'));
    }
}
