<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function index()
    {
        $accounts = Account::latest()->paginate(10);
        return view('accounts.index', compact('accounts'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'currency' => 'required|string|max:10',
            'balance' => 'required|numeric',
            'budget' => 'required|numeric',
            'notes' => 'nullable|string',
        ]);

        $data['user_id'] = auth()->id() ?? 1;

        Account::create($data);

        return redirect()->route('accounts.index')->with('success', 'Account created.');
    }

    public function show(Account $account)
    {
        return view('accounts.show', compact('account'));
    }

    public function edit(Account $account)
    {
        return view('accounts.edit', compact('account'));
    }

    public function update(Request $request, Account $account)
    {
        $data = $request->validate([
            'currency' => 'required|string|max:10',
            'balance' => 'required|numeric',
            'budget' => 'required|numeric',
            'notes' => 'nullable|string',
        ]);

        $account->update($data);

        return redirect()->route('accounts.index')->with('success', 'Account updated.');
    }

    public function destroy(Account $account)
    {
        $account->delete();
        return back()->with('success', 'Account deleted.');
    }
}
