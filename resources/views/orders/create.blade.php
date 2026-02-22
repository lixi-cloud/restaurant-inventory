@extends('layouts.app')

@section('title', 'Create Order - Restaurant Inventory')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="text-white mb-4">
            <i class="fas fa-plus-circle me-2"></i>
            Create New Order
        </h2>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('orders.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>
            Back to Orders
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h6 class="mb-0">New Order Form</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('orders.store') }}" method="POST" id="create-order-form">
                    @csrf

                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Select menu items and quantities. System will automatically check stock availability.
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Select Menu Items</label>
                        <div id="order-items-container">
                            <div class="row mb-3 order-item-row bg-light p-3 rounded">
                                <div class="col-md-5">
                                    <select name="items[0][menu_item_id]" class="form-control menu-item-select" required>
                                        <option value="">-- Select Menu Item --</option>
                                        @foreach($menuItems as $item)
                                            <option value="{{ $item->id }}" 
                                                    data-price="{{ $item->price }}"
                                                    data-name="{{ $item->name }}">
                                                {{ $item->name }} - ${{ number_format($item->price, 2) }}
                                                @if(!$item->is_available)
                                                    (Not Available)
                                                @endif
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <input type="number" 
                                           name="items[0][quantity]" 
                                           class="form-control quantity-input" 
                                           placeholder="Quantity" 
                                           min="1" 
                                           value="1" 
                                           required>
                                </div>
                                <div class="col-md-3">
                                    <button type="button" class="btn btn-danger remove-order-item" disabled style="opacity: 0.5;">
                                        <i class="fas fa-trash"></i> Remove
                                    </button>
                                </div>
                            </div>
                        </div>
                        <button type="button" id="add-order-item" class="btn btn-sm btn-primary mt-2">
                            <i class="fas fa-plus"></i> Add Another Item
                        </button>
                    </div>

                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="notes" class="form-label fw-bold">Order Notes (Optional)</label>
                            <textarea class="form-control" 
                                      id="notes" 
                                      name="notes" 
                                      rows="3"
                                      placeholder="Any special instructions or notes for this order...">{{ old('notes') }}</textarea>
                        </div>
                    </div>

                    <div class="alert" id="stock-check-result" style="display: none;">
                        <!-- Stock check result will appear here -->
                    </div>

                    <hr>

                    <div class="text-end">
                        <a href="{{ route('orders.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times me-2"></i>
                            Cancel
                        </a>
                        <button type="submit" class="btn btn-success" id="submit-order">
                            <i class="fas fa-check-circle me-2"></i>
                            Create Order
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
    let itemIndex = 1;

    // Add new order item row
    document.getElementById('add-order-item').addEventListener('click', function() {
        const container = document.getElementById('order-items-container');
        const template = `
            <div class="row mb-3 order-item-row bg-light p-3 rounded">
                <div class="col-md-5">
                    <select name="items[${itemIndex}][menu_item_id]" class="form-control menu-item-select" required>
                        <option value="">-- Select Menu Item --</option>
                        @foreach($menuItems as $item)
                            <option value="{{ $item->id }}" 
                                    data-price="{{ $item->price }}"
                                    data-name="{{ $item->name }}">
                                {{ $item->name }} - ${{ number_format($item->price, 2) }}
                                @if(!$item->is_available)
                                    (Not Available)
                                @endif
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <input type="number" name="items[${itemIndex}][quantity]" 
                           class="form-control quantity-input" 
                           placeholder="Quantity" min="1" value="1" required>
                </div>
                <div class="col-md-3">
                    <button type="button" class="btn btn-danger remove-order-item">
                        <i class="fas fa-trash"></i> Remove
                    </button>
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', template);
        itemIndex++;
    });

    // Remove order item row
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-order-item') || e.target.closest('.remove-order-item')) {
            const button = e.target.closest('.remove-order-item');
            const rows = document.querySelectorAll('.order-item-row');
            if (rows.length > 1) {
                button.closest('.order-item-row').remove();
            } else {
                alert('You need at least one item in the order.');
            }
        }
    });

    // Stock check before submit
    document.getElementById('create-order-form').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const items = [];
        let hasEmptySelection = false;
        
        document.querySelectorAll('.order-item-row').forEach(row => {
            const menuItemId = row.querySelector('.menu-item-select').value;
            const quantity = row.querySelector('.quantity-input').value;
            
            if (!menuItemId) {
                hasEmptySelection = true;
                return;
            }
            
            if (menuItemId && quantity) {
                items.push({
                    menu_item_id: menuItemId,
                    quantity: quantity
                });
            }
        });

        if (hasEmptySelection) {
            alert('Please select a menu item for all rows.');
            return;
        }

        if (items.length === 0) {
            alert('Please add at least one item to the order.');
            return;
        }

        // Show loading state
        const submitBtn = document.getElementById('submit-order');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Checking Stock...';
        submitBtn.disabled = true;

        // Check stock availability
        fetch('{{ route("orders.check-availability") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ items: items })
        })
        .then(response => response.json())
        .then(data => {
            const resultDiv = document.getElementById('stock-check-result');
            if (data.available) {
                resultDiv.className = 'alert alert-success';
                resultDiv.innerHTML = '<i class="fas fa-check-circle me-2"></i> ✅ All items are available! Creating order...';
                resultDiv.style.display = 'block';
                
                // Submit the form
                document.getElementById('create-order-form').submit();
            } else {
                resultDiv.className = 'alert alert-danger';
                let html = '<i class="fas fa-exclamation-circle me-2"></i> ❌ Some items are not available:<br><ul>';
                data.unavailable_items.forEach(item => {
                    html += `<li>${item.menu_item}: Need ${item.required} ${item.ingredient}, Available: ${item.available}</li>`;
                });
                html += '</ul>';
                resultDiv.innerHTML = html;
                resultDiv.style.display = 'block';
                
                // Reset button
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }
        })
        .catch(error => {
            alert('Error checking availability. Please try again.');
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        });
    });
</script>
@endpush