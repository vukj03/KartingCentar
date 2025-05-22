<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class PublicController extends Controller
{
    public function index()
    {
        $products = Product::all(); // ili Product::all();
        return view('index', compact('products'));
    }
}
