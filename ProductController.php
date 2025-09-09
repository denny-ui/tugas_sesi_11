<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Data produk dalam bentuk array (bisa dari database nanti)
    private $products = [
        [
            'id' => 1,
            'name' => 'Kabel Listrik 2.5mm',
            'price' => 75000,
            'description' => 'Kabel listrik tahan panas untuk instalasi rumah.',
            'image' => 'https://via.placeholder.com/200x150?text=Kabel+Listrik',
            'category' => 'catu-daya'
        ],
        [
            'id' => 2,
            'name' => 'Stop Kontak Tunggal',
            'price' => 25000,
            'description' => 'Stop kontak dengan daya tahan tinggi.',
            'image' => 'https://via.placeholder.com/200x150?text=Stop+Kontak',
            'category' => 'catu-daya'
        ],
        [
            'id' => 3,
            'name' => 'Pipa PVC 4 inch',
            'price' => 45000,
            'description' => 'Pipa PVC untuk saluran air bersih.',
            'image' => 'https://via.placeholder.com/200x150?text=Pipa+PVC',
            'category' => 'pipa'
        ],
        [
            'id' => 4,
            'name' => 'Semen Portland',
            'price' => 60000,
            'description' => 'Semen berkualitas tinggi untuk cor dak dan struktur.',
            'image' => 'https://via.placeholder.com/200x150?text=Semen',
            'category' => 'semen'
        ],
    ];

    public function index()
    {
        // Kirim data produk ke view
        return view('products.index', [
            'products' => $this->products
        ]);
    }
}