<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function create() 
    {
        $novoProduto = new Product();
        $novoProduto->name = 'Camiseta';
        $novoProduto->price = 59.99;
        $novoProduto->save();

        return "Produto criado com sucesso!";


    }

    public function index()
    {
        $produtos = Product::all();
        return view ('products.index', ['produtos' => $produtos]);
    }
}
