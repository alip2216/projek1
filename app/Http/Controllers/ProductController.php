<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Products;

class ProductController extends Controller
{
    /**
     * Display a listing of products.
     */
    public function index()
    {
        // Ambil semua produk aktif
        $products = Products::latest()->get();

        return view('products.index', compact('products'));
    }
}
