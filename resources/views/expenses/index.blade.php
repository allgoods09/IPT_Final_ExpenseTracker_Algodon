@extends('layouts.app')
@section('title','Expenses')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">📜 Expense Log</h2>
    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#createExpenseModal">
        ➕ Add New Expense
    </button>
</div>

<div class="card shadow-lg">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead class="table-dark">
                    <tr>
                        <th style="width: 5%;">#</th>
                        <th style="width: 10%;">Date</th>
                        <th style="width: 20%;">Category</th>
                        <th style="width: 15%;">Amount</th>
                        <th style="width: 15%;">Method</th>
                        <th>Note</th>
                        <th style="width: 10%;">Receipt</th>
                        <th style="width: 15%;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($expenses as $e)
                    <tr>
                        <td class="align-middle">{{ $e->id }}</td>
                        <td class="align-middle">{{ \Carbon\Carbon::parse($e->date)->format('M d, Y') }}</td>
                        <td class="align-middle">
                            @if($e->category)
                                <span class="badge text-white px-3 py-2" style="background-color:{{ $e->category->color ?? '#6c757d' }}">
                                    {{ $e->category->name }}
                                </span>
                            @else
                                <span class="text-light">- No Category -</span>
                            @endif
                        </td>
                        <td class="align-middle text-danger"> {{ number_format($e->amount, 2) }}</td>
                        <td class="align-middle">{{ ucfirst($e->method) }}</td>
                        <td class="align-middle text-light">{{ Str::limit($e->note, 60) }}</td>
                        <td class="align-middle">
                            @if($e->receipt)
                                <a href="{{ asset('storage/'.$e->receipt) }}" target="_blank" class="btn btn-sm btn-outline-info" title="View Receipt">View</a>
                            @else
                                <span class="text-light">-</span>
                            @endif
                        </td>
                        <td class="align-middle">
                            <button
                                type="button"
                                class="btn btn-sm btn-outline-info me-2 edit-btn"
                                data-bs-toggle="modal"
                                data-bs-target="#editExpenseModal"
                                data-id="{{ $e->id }}"
                                data-category-id="{{ $e->category_id }}"
                                data-amount="{{ $e->amount }}" data-method="{{ $e->method }}"
                                data-method="{{ $e->method }}"
                                data-date="{{ $e->date }}"
                                data-note="{{ $e->note }}"
                                data-receipt-url="{{ $e->receipt ? asset('storage/'.$e->receipt) : '' }}"
                                title="Edit"
                            >
                                <i class="bi bi-pencil"></i>
                            </button>
                            <form action="{{ route('expenses.destroy',$e) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this expense?')" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-light py-4">No expenses recorded.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($expenses->hasPages())
        <div class="card-footer bg-transparent border-0">
            {{ $expenses->links() }}
        </div>
    @endif
</div>

{{-- ---------------------------------------------------------------- --}}
## ➕ Create Expense Modal
{{-- ---------------------------------------------------------------- --}}
<div class="modal fade" id="createExpenseModal" tabindex="-1" aria-labelledby="createExpenseModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-dark border-danger">
            <div class="modal-header border-bottom border-danger">
                <h5 class="modal-title text-danger" id="createExpenseModalLabel">💸 Log New Expense</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="{{ route('expenses.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="createCategorySelect" class="form-label">Category</label>
                                <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" id="createCategorySelect" required>
                                    <option value="" disabled selected>Select an expense category</option>
                                    @foreach($categories as $id => $name)
                                        <option value="{{ $id }}" {{ old('category_id') == $id ? 'selected' : '' }}>{{ $name }}</option>
                                    @endforeach
                                </select>
                                @error('category_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>

                            <div class="mb-3">
                                <label for="createAmountInput" class="form-label">Amount</label> <input type="number" step="0.01" name="amount" value="{{ old('amount') }}" class="form-control @error('amount') is-invalid @enderror" id="createAmountInput" required>
                                @error('amount')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>

                            <div class="mb-3">
                                <label for="createMethodSelect" class="form-label">Payment Method</label>
                                <select name="method" class="form-select" id="createMethodSelect" required>
                                    <option value="cash" {{ old('method') == 'cash' ? 'selected' : '' }}>Cash</option>
                                    <option value="bank" {{ old('method') == 'bank' ? 'selected' : '' }}>Bank Transfer/Debit</option>
                                    <option value="creditcard" {{ old('method') == 'creditcard' ? 'selected' : '' }}>Credit Card</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="createDateInput" class="form-label">Date of Expense</label>
                                <input type="date" name="date" value="{{ old('date', now()->toDateString()) }}" class="form-control" id="createDateInput" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="createReceiptInput" class="form-label">Receipt (Image Upload)</label>
                                <input type="file" name="receipt" class="form-control @error('receipt') is-invalid @enderror" id="createReceiptInput">
                                <small class="form-text text-light">Max file size 2MB (jpg, png, pdf)</small>
                                @error('receipt')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>

                            <div class="mb-3">
                                <label for="createNoteTextarea" class="form-label">Note / Description</label>
                                <textarea name="note" class="form-control" id="createNoteTextarea" rows="4" placeholder="e.g., Groceries at MegaMart">{{ old('note') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top border-danger">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">✅ Save Expense</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ---------------------------------------------------------------- --}}
## ✏️ Edit Expense Modal
{{-- ---------------------------------------------------------------- --}}
<div class="modal fade" id="editExpenseModal" tabindex="-1" aria-labelledby="editExpenseModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-dark border-warning">
            <div class="modal-header border-bottom border-warning">
                <h5 class="modal-title text-warning" id="editExpenseModalLabel">✏️ Edit Expense</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editExpenseForm" method="POST" action="" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <p class="text-muted small text-center mb-4">Editing Expense ID: <strong id="expenseIdDisplay" class="text-warning"></strong></p>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="editCategorySelect" class="form-label">Category</label>
                                <select name="category_id" class="form-select" id="editCategorySelect" required>
                                    @foreach($categories as $id => $name)
                                        <option value="{{ $id }}">{{ $name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="editAmountInput" class="form-label">Amount</label> <input type="number" step="0.01" name="amount" class="form-control" id="editAmountInput" required>
                            </div>

                            <div class="mb-3">
                                <label for="editMethodSelect" class="form-label">Payment Method</label>
                                <select name="method" class="form-select" id="editMethodSelect" required>
                                    <option value="cash">Cash</option>
                                    <option value="bank">Bank Transfer/Debit</option>
                                    <option value="creditcard">Credit Card</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="editDateInput" class="form-label">Date of Expense</label>
                                <input type="date" name="date" class="form-control" id="editDateInput" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="editReceiptInput" class="form-label">Receipt (Upload new or leave blank)</label>
                                <input type="file" name="receipt" class="form-control" id="editReceiptInput">
                                <small class="form-text text-muted" id="currentReceiptDisplay"></small>
                            </div>

                            <div class="mb-3">
                                <label for="editNoteTextarea" class="form-label">Note / Description</label>
                                <textarea name="note" class="form-control" id="editNoteTextarea" rows="4" placeholder="e.g., Groceries at MegaMart"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top border-warning">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning text-dark">🔄 Update Expense</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ---------------------------------------------------------------- --}}
## ⚙️ Expense Modal JavaScript Logic
{{-- ---------------------------------------------------------------- --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const editExpenseModal = document.getElementById('editExpenseModal');
        const editExpenseForm = document.getElementById('editExpenseForm');
        
        editExpenseModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget; 

            // Extract info from data-* attributes
            const expenseId = button.getAttribute('data-id');
            const categoryId = button.getAttribute('data-category-id');
            const amount = button.getAttribute('data-amount');
            const method = button.getAttribute('data-method');
            const date = button.getAttribute('data-date');
            const note = button.getAttribute('data-note');
            const receiptUrl = button.getAttribute('data-receipt-url');

            // 1. Update the form's action URL
            const routePrefix = "{{ url('expenses') }}";
            editExpenseForm.action = `${routePrefix}/${expenseId}`;

            // 2. Update modal title and form fields with data
            document.getElementById('expenseIdDisplay').textContent = expenseId;
            document.getElementById('editCategorySelect').value = categoryId;
            document.getElementById('editAmountInput').value = amount;
            document.getElementById('editMethodSelect').value = method;
            document.getElementById('editDateInput').value = date;
            document.getElementById('editNoteTextarea').value = note;
            
            // 3. Handle Receipt link display
            const receiptDisplay = document.getElementById('currentReceiptDisplay');
            if (receiptUrl) {
                receiptDisplay.innerHTML = `Current: <a href="${receiptUrl}" target="_blank" class="text-decoration-none">View Receipt</a> (Upload to replace)`;
            } else {
                receiptDisplay.textContent = 'No receipt currently uploaded.';
            }
        });
        
        // Check for validation errors and automatically show the modal if needed (Create)
        @if ($errors->any() && Route::is('expenses.store'))
            var createModal = new bootstrap.Modal(document.getElementById('createExpenseModal'));
            createModal.show();
        @endif
    });
</script>

@endsection