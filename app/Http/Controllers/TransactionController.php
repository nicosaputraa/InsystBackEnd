<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($data['product_id']);

        if ($product->stock < $data['quantity']) {
            return response()->json([
                'message' => 'Stok produk tidak mencukupi'
            ], 400);
        }

        $totalPrice = $product->price * $data['quantity'];

        $transaction = Transaction::create([
            'product_id'  => $product->id,
            'quantity'    => $data['quantity'],
            'total_price' => $totalPrice,
        ]);

        $product->decrement('stock', $data['quantity']);

        return $transaction;
    }
}
