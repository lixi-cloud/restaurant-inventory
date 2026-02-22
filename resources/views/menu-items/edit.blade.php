@extends('layouts.app')

@section('title', 'Edit Menu Item - Restaurant Inventory')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-edit me-2"></i>
                    Edit Menu Item: {{ $menuItem->name }}
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('menu-items.update', $menuItem) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Item Name <span class="text-danger">*</span></label>
                            <input type="text" 
                                   class="form-control @error('name') is-invalid @enderror" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name', $menuItem->name) }}" 
                                   required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="category_id" class="form-label">Category <span class="text-danger">*</span></label>
                            <select class="form-control @error('category_id') is-invalid @enderror" 
                                    id="category_id" 
                                    name="category_id" 
                                    required>
                                <option value="">Select Category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" 
                                        {{ old('category_id', $menuItem->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="price" class="form-label">Price ($) <span class="text-danger">*</span></label>
                            <input type="number" 
                                   step="0.01" 
                                   class="form-control @error('price') is-invalid @enderror" 
                                   id="price" 
                                   name="price" 
                                   value="{{ old('price', $menuItem->price) }}" 
                                   required>
                            @error('price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="image" class="form-label">Image</label>
                            <input type="file" 
                                   class="form-control @error('image') is-invalid @enderror" 
                                   id="image" 
                                   name="image" 
                                   accept="image/*">
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            
                            @if($menuItem->image)
                                <div class="mt-2" id="current-image">
                                    <img src="{{ asset('storage/'.$menuItem->image) }}" 
                                         alt="{{ $menuItem->name }}" 
                                         style="max-width: 200px; max-height: 200px;">
                                    <p class="text-muted mt-1">Current image</p>
                                </div>
                            @endif
                            
                            <div id="image-preview-container" class="mt-2 d-none">
                                <img id="image-preview" src="#" alt="Preview" style="max-width: 200px; max-height: 200px;">
                                <p class="text-muted mt-1">New image preview</p>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" 
                                  name="description" 
                                  rows="3">{{ old('description', $menuItem->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="is_available" id="is_available" value="1"
                                {{ old('is_available', $menuItem->is_available) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_available">
                                Available for ordering
                            </label>
                        </div>
                    </div>

                    <div class="card mb-3">
                        <div class="card-header">
                            <h6 class="mb-0">Recipe Ingredients</h6>
                        </div>
                        <div class="card-body">
                            <div id="ingredients-container">
                                @php
                                    $oldIngredients = old('ingredients', $menuItem->ingredients->map(function($ing) {
                                        return ['id' => $ing->id, 'quantity' => $ing->pivot->quantity_required];
                                    })->toArray());
                                @endphp

                                @foreach($oldIngredients as $index => $ingredient)
                                    <div class="row mb-3 ingredient-row">
                                        <div class="col-md-5">
                                            <select name="ingredients[{{ $index }}][id]" class="form-control" required>
                                                <option value="">Select Ingredient</option>
                                                @foreach($ingredients as $ing)
                                                    <option value="{{ $ing->id }}" 
                                                        {{ $ingredient['id'] == $ing->id ? 'selected' : '' }}>
                                                        {{ $ing->name }} ({{ $ing->unit }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-5">
                                            <input type="number" 
                                                   step="0.01" 
                                                   name="ingredients[{{ $index }}][quantity]" 
                                                   class="form-control" 
                                                   placeholder="Quantity"
                                                   value="{{ $ingredient['quantity'] }}"
                                                   required>
                                        </div>
                                        <div class="col-md-2">
                                            <button type="button" class="btn btn-danger remove-ingredient">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <button type="button" id="add-ingredient" class="btn btn-sm btn-primary">
                                <i class="fas fa-plus"></i> Add Ingredient
                            </button>
                        </div>
                    </div>

                    <div class="text-end">
                        <a href="{{ route('menu-items.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times me-2"></i>
                            Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>
                            Update Menu Item
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let ingredientIndex = {{ count(old('ingredients', $menuItem->ingredients)) }};

    document.getElementById('add-ingredient')?.addEventListener('click', function() {
        const container = document.getElementById('ingredients-container');
        const template = `
            <div class="row mb-3 ingredient-row">
                <div class="col-md-5">
                    <select name="ingredients[${ingredientIndex}][id]" class="form-control" required>
                        <option value="">Select Ingredient</option>
                        @foreach($ingredients as $ingredient)
                            <option value="{{ $ingredient->id }}">{{ $ingredient->name }} ({{ $ingredient->unit }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-5">
                    <input type="number" step="0.01" name="ingredients[${ingredientIndex}][quantity]" 
                           class="form-control" placeholder="Quantity" required>
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-danger remove-ingredient">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', template);
        ingredientIndex++;
    });

    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-ingredient') || e.target.closest('.remove-ingredient')) {
            const button = e.target.closest('.remove-ingredient');
            button.closest('.ingredient-row').remove();
        }
    });

    document.getElementById('image')?.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('image-preview').src = e.target.result;
                document.getElementById('image-preview-container').classList.remove('d-none');
                document.getElementById('current-image')?.classList.add('d-none');
            }
            reader.readAsDataURL(file);
        }
    });
</script>
@endpush