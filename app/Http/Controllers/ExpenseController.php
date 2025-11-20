<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Category;
use App\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ExpenseController extends Controller
{
    public function index()
    {
        $expenses = Expense::with(['category','user'])->latest()->paginate(12);

        $categories = Category::all()->pluck('name', 'id'); 

        return view('expenses.index', [
            'expenses' => $expenses,
            'categories' => $categories,
        ]);
    }

    public function create()
    {
        $categories = Category::pluck('name','id');
        $accounts = Account::pluck('currency','id'); 
        return view('expenses.create', compact('categories','accounts'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'amount' => 'required|numeric|min:0.01',
            'method' => 'required|in:cash,bank,creditcard',
            'receipt' => 'nullable|file|image|max:2048',
            'date' => 'required|date',
            'note' => 'nullable|string',

        ]);

        $data['user_id'] = auth()->id();

        if ($request->hasFile('receipt')) {
            $data['receipt'] = $request->file('receipt')->store('receipts','public');
        }

        Expense::create($data);

        return redirect()->route('expenses.index')->with('success','Expense added.');
    }
    

    public function edit(Expense $expense)
{
    $categories = Category::all(); // <-- full objects
    return view('expenses.edit', compact('expense','categories'));
}

    public function update(Request $request, Expense $expense)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'amount' => 'required|numeric|min:0.01',
            'method' => 'required|in:cash,bank,creditcard',
            'receipt' => 'nullable|file|image|max:2048',
            'date' => 'required|date',
            'note' => 'nullable|string',
        ]);

        if ($request->hasFile('receipt')) {
            // optional: delete old receipt
            if ($expense->receipt && \Storage::disk('public')->exists($expense->receipt)) {
                \Storage::disk('public')->delete($expense->receipt);
            }
            $data['receipt'] = $request->file('receipt')->store('receipts','public');
        }

        $expense->update($data);

        return redirect()->route('expenses.index')->with('success','Expense updated.');
    }

    public function destroy(Expense $expense)
    {
        if ($expense->receipt && \Storage::disk('public')->exists($expense->receipt)) {
            \Storage::disk('public')->delete($expense->receipt);
        }
        $expense->delete();
        return back()->with('success','Expense deleted.');
    }

    
}
