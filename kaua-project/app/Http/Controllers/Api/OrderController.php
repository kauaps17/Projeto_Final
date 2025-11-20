<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        // Simular criação de pedido (POST)
        $order = [
            'id' => rand(1000, 5000),
            'product' => $request->input('product', 'Notebook'),
            'quantity' => $request->input('quantity', 2)
        ];

        return response()->json([
            'status' => 'success',
            'order' => $order
        ]);
    }

    public function index()
    {
        
        $order = [
            'id' => rand(1000, 5000),
            'product' => 'Smartphone',
            'quantity' => 1
        ];

        return response()->json([
            'status' => 'success',
            'order' => $order,
            'message' => 'Sua compra foi finalizada com sucesso!!'
        ]);
    }
}   