@extends('layouts.app')

@section('title', 'Create Ingredient - Restaurant Inventory')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-plus-circle me-2"></i>
                    Create New Ingredient
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('ingredients.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label">Ingredient Name <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control @error('name') is-invalid @enderror" 
                               id="name" 
                               name="name" 
                               value="{{ old('name') }}" 
                               placeholder="e.g., Tomato, Cheese, Flour"
                               required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="unit" class="form-label">Unit <span class="text-danger">*</span></label>
                        <select class="form-control @error('unit') is-invalid @enderror" 
                                id="unit" 
                                name="unit" 
                                required>
                            <option value="">Select Unit</option>
                            <option value="kg" {{ old('unit') == 'kg' ? 'selected' : '' }}>Kilogram (kg)</option>
                            <option value="gram" {{ old('unit') == 'gram' ? 'selected' : '' }}>Gram (g)</option>
                            <option value="piece" {{ old('unit') == 'piece' ? 'selected' : '' }}>Piece (pcs)</option>
                            <option value="liter" {{ old('unit') == 'liter' ? 'selected' : '' }}>Liter (L)</option>
                            <option value="ml" {{ old('unit') == 'ml' ? 'selected' : '' }}>Milliliter (ml)</option>
                        </select>
                        @error('unit')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="current_stock" class="form-label">Current Stock <span class="text-danger">*</span></label>
                            <input type="number" 
                                   step="0.01" 
                                   class="form-control @error('current_stock') is-invalid @enderror" 
                                   id="current_stock" 
                                   name="current_stock" 
                                   value="{{ old('current_stock', 0) }}" 
                                   required>
                            @error('current_stock')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="minimum_stock" class="form-label">Minimum Stock Alert <span class="text-danger">*</span></label>
                            <input type="number" 
                                   step="0.01" 
                                   class="form-control @error('minimum_stock') is-invalid @enderror" 
                                   id="minimum_stock" 
                                   name="minimum_stock" 
                                   value="{{ old('minimum_stock', 0) }}" 
                                   required>
                            @error('minimum_stock')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">You'll be alerted when stock goes below this level</small>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="unit_price" class="form-label">Unit Price ($)</label>
                        <input type="number" 
                               step="0.01" 
                               class="form-control @error('unit_price') is-invalid @enderror" 
                               id="unit_price" 
                               name="unit_price" 
                               value="{{ old('unit_price') }}"
                               placeholder="e.g., 2.50">
                        @error('unit_price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Optional - used for cost calculations</small>
                    </div>

                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Note:</strong> Initial stock will be recorded in stock movements.
                    </div>

                    <div class="text-end">
                        <a href="{{ route('ingredients.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times me-2"></i>
                            Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>
                            Create Ingredient
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection