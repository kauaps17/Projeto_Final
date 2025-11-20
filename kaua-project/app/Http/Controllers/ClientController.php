<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ClientController extends Controller
{
    public function notification()
    {
        // Exercício 1: NotificationService
        $notificationService = new \App\Services\NotificationService();
        return $notificationService->sendNotification('Juliana', 'Sua compra foi confirmada!');
    }

    public function createOrder()
    {
        // Exercício 3: Consumir API usando 127.0.0.1 em vez de localhost
        try {
            $response = Http::timeout(10)->post('http://127.0.0.1:8000/api/orders', [
                'product' => 'Smartphone',
                'quantity' => 1
            ]);

            if ($response->successful()) {
                return $response->json();
            } else {
                return response()->json([
                    'error' => 'Erro na requisição: ' . $response->status()
                ], 500);
            }
            
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Erro: ' . $e->getMessage()
            ], 500);
        }
    }
}