@extends('layouts.app')
@section('title', 'Accounts')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">💳 Accounts Overview</h2>
    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#createAccountModal">
        ➕ Add New Account
    </button>
</div>

<div class="card shadow-lg">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Currency</th>
                        <th>Balance</th>
                        <th>Budget Limit</th>
                        <th>Notes</th>
                        <th style="width: 150px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($accounts as $acc)
                    <tr>
                        <td class="align-middle">{{ $acc->id }}</td>
                        <td class="align-middle"><strong>{{ $acc->currency }}</strong></td>
                        <td class="align-middle text-info">
                            {{ $acc->currency }} {{ number_format($acc->balance, 2) }}
                        </td>
                        <td class="align-middle text-danger">
                            {{ $acc->currency }} {{ number_format($acc->budget, 2) }}
                        </td>
                        <td class="align-middle text-light">{{ Str::limit($acc->notes, 50) }}</td>
                        <td class="align-middle">
                            <button
                                type="button"
                                class="btn btn-sm btn-outline-info me-2 edit-btn"
                                data-bs-toggle="modal"
                                data-bs-target="#editAccountModal"
                                data-id="{{ $acc->id }}"
                                data-currency="{{ $acc->currency }}"
                                data-balance="{{ $acc->balance }}"
                                data-budget="{{ $acc->budget }}"
                                data-notes="{{ $acc->notes }}"
                                title="Edit"
                            >
                                <i class="bi bi-pencil"></i> Edit
                            </button>
                            <form action="{{ route('accounts.destroy', $acc) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this account? This action cannot be undone.')" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-light py-4">No accounts found. Start by adding one!</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($accounts->hasPages())
        <div class="card-footer bg-transparent border-0">
            {{ $accounts->links() }}
        </div>
    @endif
</div>

{{-- ---------------------------------------------------------------- --}}
## ➕ Create Account Modal
{{-- ---------------------------------------------------------------- --}}
<div class="modal fade" id="createAccountModal" tabindex="-1" aria-labelledby="createAccountModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark border-info">
            <div class="modal-header border-bottom border-info">
                <h5 class="modal-title text-info" id="createAccountModalLabel">✨ Create New Account</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="{{ route('accounts.store') }}">
                @csrf
                <div class="modal-body">
                    <div class="form-floating mb-3">
                        <input name="currency" class="form-control @error('currency') is-invalid @enderror" id="createCurrencyInput" placeholder="" required>
                        <label for="createCurrencyInput">Currency</label>
                        @error('currency')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-floating mb-3">
                        <input name="balance" type="number" step="0.01" class="form-control @error('balance') is-invalid @enderror" id="createBalanceInput" placeholder="" required>
                        <label for="createBalanceInput">Starting Balance</label>
                        @error('balance')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-floating mb-3">
                        <input name="budget" type="number" step="0.01" class="form-control @error('budget') is-invalid @enderror" id="createBudgetInput" placeholder="" required>
                        <label for="createBudgetInput">Monthly Budget Limit</label>
                        @error('budget')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-floating mb-0">
                        <textarea name="notes" class="form-control" placeholder="" id="createNotesTextarea" style="height: 100px">{{ old('notes') }}</textarea>
                        <label for="createNotesTextarea">Notes (Optional)</label>
                    </div>
                </div>
                <div class="modal-footer border-top border-info">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">💾 Save Account</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ---------------------------------------------------------------- --}}
## ✏️ Edit Account Modal
{{-- ---------------------------------------------------------------- --}}
<div class="modal fade" id="editAccountModal" tabindex="-1" aria-labelledby="editAccountModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark border-warning">
            <div class="modal-header border-bottom border-warning">
                <h5 class="modal-title text-warning" id="editAccountModalLabel">✏️ Edit Account</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            {{-- Form action is set by JavaScript --}}
            <form id="editAccountForm" method="POST" action="">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <p class="text-light small text-center mb-4">Editing Account ID: <strong id="accountIdDisplay" class="text-warning"></strong></p>

                    <div class="form-floating mb-3">
                        <input type="text" name="currency" class="form-control" id="editCurrencyInput" placeholder="" required>
                        <label for="editCurrencyInput">Currency</label>
                    </div>

                    <div class="form-floating mb-3">
                        <input type="number" name="balance" class="form-control" id="editBalanceInput" step="0.01" placeholder="" required>
                        <label for="editBalanceInput">Balance</label>
                    </div>

                    <div class="form-floating mb-3">
                        <input type="number" name="budget" class="form-control" id="editBudgetInput" step="0.01" placeholder="" required>
                        <label for="editBudgetInput">Monthly Budget Limit</label>
                    </div>

                    <div class="form-floating mb-0">
                        <textarea name="notes" class="form-control" placeholder="" id="editNotesTextarea" style="height: 100px"></textarea>
                        <label for="editNotesTextarea">Notes (Optional)</label>
                    </div>
                </div>
                <div class="modal-footer border-top border-warning">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning text-dark">🔄 Update Account</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ---------------------------------------------------------------- --}}
## ⚙️ Modal JavaScript Logic (The Fix)
{{-- ---------------------------------------------------------------- --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const editAccountModal = document.getElementById('editAccountModal');
        const editAccountForm = document.getElementById('editAccountForm');
        
        editAccountModal.addEventListener('show.bs.modal', function (event) {
            // Button that triggered the modal
            const button = event.relatedTarget; 

            // Extract info from data-* attributes
            const accountId = button.getAttribute('data-id');
            const currency = button.getAttribute('data-currency');
            const balance = button.getAttribute('data-balance');
            const budget = button.getAttribute('data-budget');
            const notes = button.getAttribute('data-notes');

            // 1. Update the form's action URL
            const routePrefix = "{{ url('accounts') }}";
            editAccountForm.action = `${routePrefix}/${accountId}`;

            // 2. Update modal title and form fields with data
            document.getElementById('accountIdDisplay').textContent = accountId;
            document.getElementById('editCurrencyInput').value = currency;
            document.getElementById('editBalanceInput').value = balance;
            document.getElementById('editBudgetInput').value = budget;
            document.getElementById('editNotesTextarea').value = notes;
        });
        
        // Check for validation errors and automatically show the modal if needed (Create)
        @if ($errors->any() && Route::is('accounts.store'))
            var createModal = new bootstrap.Modal(document.getElementById('createAccountModal'));
            createModal.show();
        @endif
    });
</script>

@endsection