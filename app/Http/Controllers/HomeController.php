<?php

namespace App\Http\Controllers;

use App\Models\Product; // <-- Tambahkan ini
use Illuminate\Http\Request;
use Illuminate\View\View; // <-- Tambahkan ini

class HomeController extends Controller
{
    /**
     * Menampilkan halaman utama dengan daftar produk.
     */
    public function index(): View
    {
        // Ambil semua produk, urutkan dari yang terbaru, dan paginasi
        $products = Product::with('category')->latest()->paginate(12);

        // Kirim data produk ke view 'welcome'
        return view('welcome', compact('products'));
    }

    /**
     * Menampilkan halaman detail satu produk.
     */
    public function show(Product $product): View
    {
        // Laravel akan otomatis mencari produk berdasarkan slug dari URL
        return view('product-detail', compact('product'));
    }
}