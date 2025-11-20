<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Store;

class HomeController extends Controller
{
    public function index()
    {
        
        $stores = Store::with(['products' => function($query){
            $query->latest()->take(3);
        }])->get();

        return view('beranda', compact('stores'));
    }
}
