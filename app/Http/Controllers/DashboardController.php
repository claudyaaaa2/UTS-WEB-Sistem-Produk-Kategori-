<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCategories = Category::count();
        $totalProducts = Product::count();
        $categories = Category::latest()->take(5)->get();
        $products = Product::latest()->take(5)->get();

        return view('dashboard', compact('totalCategories', 'totalProducts', 'categories', 'products'));
    }
}