@extends('layouts.app')

@section('title', 'Ingredients - Restaurant Inventory')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="text-white mb-4">
            <i class="fas fa-boxes me-2"></i>
            Ingredients
        </h2>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('ingredients.create') }}" class="btn btn-primary">
            <i class="fas fa-plus-circle me-2"></i>
            Add New Ingredient
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Unit</th>
                                <th>Current Stock</th>
                                <th>Min Stock</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($ingredients as $ingredient)
                                <tr class="{{ $ingredient->isLowStock() ? 'table-warning' : '' }}">
                                    <td>{{ $ingredient->id }}</td>
                                    <td>{{ $ingredient->name }}</td>
                                    <td>{{ $ingredient->unit }}</td>
                                    <td>{{ $ingredient->current_stock }}</td>
                                    <td>{{ $ingredient->minimum_stock }}</td>
                                    <td>
                                        @if($ingredient->isLowStock())
                                            <span class="badge bg-danger">Low Stock</span>
                                        @else
                                            <span class="badge bg-success">Good</span>
                                        @endif
                                    </td>
                                    <td>
                                        <button type="button" 
                                                class="btn btn-sm btn-success" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#addStockModal{{ $ingredient->id }}">
                                            <i class="fas fa-plus"></i> Add Stock
                                        </button>
                                        <a href="{{ route('ingredients.edit', $ingredient) }}" 
                                           class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('ingredients.destroy', $ingredient) }}" 
                                              method="POST" 
                                              class="d-inline delete-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>

                                <!-- Add Stock Modal -->
                                <div class="modal fade" id="addStockModal{{ $ingredient->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Add Stock: {{ $ingredient->name }}</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <form action="{{ route('ingredients.add-stock', $ingredient) }}" method="POST">
                                                @csrf
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label class="form-label">Current Stock</label>
                                                        <input type="text" class="form-control" value="{{ $ingredient->current_stock }} {{ $ingredient->unit }}" readonly>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Quantity to Add</label>
                                                        <input type="number" step="0.01" name="quantity" class="form-control" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Reason</label>
                                                        <input type="text" name="reason" class="form-control" placeholder="e.g., Weekly delivery" required>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                    <button type="submit" class="btn btn-success">Add Stock</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <i class="fas fa-boxes fa-3x mb-3 text-muted"></i>
                                        <p class="text-muted">No ingredients found. Click "Add New Ingredient" to create one.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $ingredients->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection