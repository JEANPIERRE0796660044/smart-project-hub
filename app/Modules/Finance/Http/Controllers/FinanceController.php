<?php

namespace App\Modules\Finance\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Finance\Models\FinanceCategory;
use App\Modules\Finance\Models\FinanceTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class FinanceController extends Controller
{
    public function categories()
    {
        return response()->json(FinanceCategory::orderBy('name')->get());
    }

    public function storeCategory(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:income,expense',
            'color' => 'nullable|string|max:20',
        ]);
        $category = FinanceCategory::create($data);
        return response()->json($category, 201);
    }

    public function index(Request $request)
    {
        $query = FinanceTransaction::with('category', 'project')
            ->when($request->type, fn ($q, $t) => $q->where('type', $t))
            ->when($request->category_id, fn ($q, $c) => $q->where('category_id', $c))
            ->when($request->from, fn ($q, $d) => $q->where('transaction_date', '>=', $d))
            ->when($request->to, fn ($q, $d) => $q->where('transaction_date', '<=', $d))
            ->orderBy('transaction_date', 'desc');

        return response()->json($query->paginate(50));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => 'required|uuid|exists:finance_categories,id',
            'type' => 'required|in:income,expense',
            'amount' => 'required|numeric|min:0',
            'currency' => 'nullable|string|size:3',
            'description' => 'nullable|string|max:500',
            'transaction_date' => 'required|date',
            'reference' => 'nullable|string|max:255',
            'payment_method' => 'nullable|string|max:100',
            'project_id' => 'nullable|uuid|exists:projects,id',
        ]);

        $data['code'] = 'TXN-' . strtoupper(Str::random(6));
        $data['created_by'] = $request->user()->id;
        $data['tenant_id'] = $request->user()->tenant_id;

        $transaction = FinanceTransaction::create($data)->load('category', 'project');
        return response()->json($transaction, 201);
    }

    public function show(FinanceTransaction $transaction)
    {
        return response()->json($transaction->load('category', 'project'));
    }

    public function update(Request $request, FinanceTransaction $transaction)
    {
        $data = $request->validate([
            'amount' => 'sometimes|numeric|min:0',
            'description' => 'nullable|string|max:500',
            'transaction_date' => 'sometimes|date',
            'reference' => 'nullable|string|max:255',
        ]);
        $transaction->update($data);
        return response()->json($transaction->fresh());
    }

    public function destroy(FinanceTransaction $transaction)
    {
        $transaction->delete();
        return response()->json(null, 204);
    }

    public function summary(Request $request)
    {
        $query = FinanceTransaction::query()
            ->when($request->from, fn ($q, $d) => $q->where('transaction_date', '>=', $d))
            ->when($request->to, fn ($q, $d) => $q->where('transaction_date', '<=', $d));

        $income = (clone $query)->where('type', 'income')->sum('amount');
        $expense = (clone $query)->where('type', 'expense')->sum('amount');

        return response()->json([
            'income' => $income,
            'expense' => $expense,
            'balance' => $income - $expense,
        ]);
    }
}
