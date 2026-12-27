<?php

namespace App\Http\Controllers;

use App\Http\Requests\TransactionRequest;
use App\Models\Category;
use App\Models\Transaction;

class TransactionController extends Controller
{
    public function index()
    {
        return view('transactions', [
            'transactions' => Transaction::with('category')->orderByDesc('date')->orderByDesc('id')->paginate(20),
            'categories' => Category::orderBy('type')->orderBy('name')->get(),
        ]);
    }

    public function store(TransactionRequest $request)
    {
        Transaction::create($request->validated());

        return redirect()->route('transactions.index')->with('status', 'Transaction added.');
    }

    public function destroy(Transaction $transaction)
    {
        $transaction->delete();

        return redirect()->route('transactions.index')->with('status', 'Transaction deleted.');
    }
}
