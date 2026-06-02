<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index()
    {
        // Gunakan mapping agar key JSON cocok dengan yang digunakan di React (misal: categoryId, date)
        $transactions = Transaction::orderBy('transaction_date', 'asc')->get()->map(function($t) {
            return [
                'id' => $t->id,
                'categoryId' => (string) $t->category_id,
                'amount' => (float) $t->amount,
                'date' => $t->transaction_date,
                'description' => $t->description
            ];
        });
        return response()->json($transactions);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'categoryId' => 'required',
            'amount' => 'required|numeric',
            'date' => 'required|date',
            'description' => 'nullable|string'
        ]);

        $transaction = Transaction::create([
            'user_id' => 1, // default user 1 for prototype
            'category_id' => $validated['categoryId'],
            'amount' => $validated['amount'],
            'transaction_date' => $validated['date'],
            'description' => $validated['description'] ?? null
        ]);

        return response()->json([
            'id' => $transaction->id,
            'categoryId' => (string) $transaction->category_id,
            'amount' => (float) $transaction->amount,
            'date' => $transaction->transaction_date,
            'description' => $transaction->description
        ], 201);
    }

    public function destroy(Transaction $transaction)
    {
        $transaction->delete();
        return response()->json(null, 204);
    }

    public function resetDaily()
    {
        $today = date('Y-m-d');
        Transaction::where('user_id', 1)->where('transaction_date', $today)->delete();
        return response()->json(['message' => 'Daily transactions reset successfully']);
    }
}
