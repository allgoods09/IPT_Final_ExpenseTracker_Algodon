@extends('layouts.app')
@section('title','Categories')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">🏷️ Expense Categories</h2>
    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#createCategoryModal">
        ➕ Add New Category
    </button>
</div>

<div class="card shadow-lg">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead class="table-dark">
                    <tr>
                        <th style="width: 5%;">#</th>
                        <th style="width: 25%;">Name</th>
                        <th style="width: 15%;">Color</th>
                        <th>Description</th>
                        <th style="width: 15%;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $c)
                    <tr>
                        <td class="align-middle">{{ $c->id }}</td>
                        <td class="align-middle"><strong>{{ $c->name }}</strong></td>
                        <td class="align-middle">
                            <span class="badge text-white px-3 py-2" style="background-color:{{ $c->color }}; border: 1px solid #333;">
                                {{ $c->color }}
                            </span>
                        </td>
                        <td class="align-middle text-light">{{ Str::limit($c->description, 80) }}</td>
                        <td class="align-middle">
                            <button
                                type="button"
                                class="btn btn-sm btn-outline-info me-2 edit-btn"
                                data-bs-toggle="modal"
                                data-bs-target="#editCategoryModal"
                                data-id="{{ $c->id }}"
                                data-name="{{ $c->name }}"
                                data-description="{{ $c->description }}"
                                data-color="{{ $c->color }}"
                                title="Edit"
                            >
                                <i class="bi bi-pencil"></i>
                            </button>
                            <form action="{{ route('categories.destroy', $c) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete the category: {{ $c->name }}?')" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-light py-4">No categories found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($categories->hasPages())
        <div class="card-footer bg-transparent border-0">
            {{ $categories->links() }}
        </div>
    @endif
</div>

{{-- ---------------------------------------------------------------- --}}
## ➕ Create Category Modal
{{-- ---------------------------------------------------------------- --}}
<div class="modal fade" id="createCategoryModal" tabindex="-1" aria-labelledby="createCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark border-primary">
            <div class="modal-header border-bottom border-primary">
                <h5 class="modal-title text-primary" id="createCategoryModalLabel">🏷️ Create New Category</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="{{ route('categories.store') }}">
                @csrf
                <div class="modal-body">
                    <div class="form-floating mb-3">
                        <input name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" id="createNameInput" placeholder="" required>
                        <label for="createNameInput">Name</label>
                        @error('name')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="createColorInput" class="form-label">Color (Pick a color for the tag)</label>
                        <input type="color" name="color" value="{{ old('color','#cccccc') }}" class="form-control form-control-color" id="createColorInput" required title="Choose your color">
                        @error('color')<div class="text-danger d-block">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-floating mb-0">
                        <textarea name="description" class="form-control" placeholder="" id="createTextarea" style="height: 100px">{{ old('description') }}</textarea>
                        <label for="createTextarea">Description (Optional)</label>
                    </div>
                </div>
                <div class="modal-footer border-top border-primary">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-primary">💾 Save Category</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ---------------------------------------------------------------- --}}
## ✏️ Edit Category Modal
{{-- ---------------------------------------------------------------- --}}
<div class="modal fade" id="editCategoryModal" tabindex="-1" aria-labelledby="editCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark border-warning">
            <div class="modal-header border-bottom border-warning">
                <h5 class="modal-title text-warning" id="editCategoryModalLabel">✏️ Edit Category</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editCategoryForm" method="POST" action="">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <p class="text-light small text-center mb-4">Editing Category ID: <strong id="categoryIdDisplay" class="text-warning"></strong></p>

                    <div class="form-floating mb-3">
                        <input type="text" name="name" class="form-control" id="editNameInput" placeholder="" required>
                        <label for="editNameInput">Name</label>
                    </div>

                    <div class="mb-3">
                        <label for="editColorInput" class="form-label">Color (Pick a color for the tag)</label>
                        <input type="color" name="color" class="form-control form-control-color" id="editColorInput" required title="Choose your color">
                    </div>

                    <div class="form-floating mb-0">
                        <textarea name="description" class="form-control" placeholder="" id="editDescriptionTextarea" style="height: 100px"></textarea>
                        <label for="editDescriptionTextarea">Description (Optional)</label>
                    </div>
                </div>
                <div class="modal-footer border-top border-warning">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning text-dark">🔄 Update Category</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ---------------------------------------------------------------- --}}
## ⚙️ Category Modal JavaScript Logic
{{-- ---------------------------------------------------------------- --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const editCategoryModal = document.getElementById('editCategoryModal');
        const editCategoryForm = document.getElementById('editCategoryForm');
        
        editCategoryModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget; 

            // Extract info from data-* attributes
            const categoryId = button.getAttribute('data-id');
            const name = button.getAttribute('data-name');
            const description = button.getAttribute('data-description');
            const color = button.getAttribute('data-color');

            // 1. Update the form's action URL
            const routePrefix = "{{ url('categories') }}";
            editCategoryForm.action = `${routePrefix}/${categoryId}`;

            // 2. Update modal title and form fields with data
            document.getElementById('categoryIdDisplay').textContent = categoryId;
            document.getElementById('editNameInput').value = name;
            document.getElementById('editDescriptionTextarea').value = description;
            document.getElementById('editColorInput').value = color;
        });
        
        // Check for validation errors and automatically show the modal if needed (Create)
        @if ($errors->any() && Route::is('categories.store'))
            var createModal = new bootstrap.Modal(document.getElementById('createCategoryModal'));
            createModal.show();
        @endif
    });
</script>

@endsection