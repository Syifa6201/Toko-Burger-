<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

use App\Models\Burger;

class BurgerController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function about()
    {
        return view('about');
    }

    public function menu(Request $request)
    {
        $search = $request->search;

        $burgers = Burger::when($search, function ($query, $search) {
            return $query->where('name', 'like', '%' . $search . '%')
                        ->orWhere('description', 'like', '%' . $search . '%');
        })->latest()->get();

        return view('menu', compact('burgers', 'search'));
    }
}