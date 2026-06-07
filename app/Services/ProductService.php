<?php

namespace App\Services;
use Illuminate\Support\Facades\Http;

class ProductService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function fetchProducts()
    {
        return Http::get('https://fakestoreapi.com/products')->json();
    }
}
