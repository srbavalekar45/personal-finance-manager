<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\TransactionRequest;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $request->validate(['category_id' => ['nullable', 'integer']]);

        return Transaction::with('category')
            ->when($request->query('category_id'), fn ($q, $id) => $q->where('category_id', $id))
            ->orderByDesc('date')->orderByDesc('id')
            ->paginate(20);
    }

    public function store(TransactionRequest $request)
    {
        $transaction = Transaction::create($request->validated());

        return response()->json($transaction->load('category'), 201);
    }

    public function show(Transaction $transaction)
    {
        return $transaction->load('category');
    }

    public function update(TransactionRequest $request, Transaction $transaction)
    {
        $transaction->update($request->validated());

        return $transaction->load('category');
    }

    public function destroy(Transaction $transaction)
    {
        $transaction->delete();

        return response()->noContent();
    }
}
