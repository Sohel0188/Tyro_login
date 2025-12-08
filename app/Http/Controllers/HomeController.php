<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    //
    public function old(){
        $products = Product::where('is_active', true)->get();
    return view('welcome', compact('products'));
    }
    public function index(){
         $products = Product::where('is_active', true)->get();
    return view('home', compact('products'));
    }
}
