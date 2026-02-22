@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-calculator"></i> Recipe Cost Calculator</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label>Select Menu Item</label>
                            <select id="menu-item-select" class="form-control">
                                @foreach($menuItems as $item)
                                    <option value="{{ $item->id }}" 
                                            data-cost="{{ $item->calculateFoodCost() }}"
                                            data-price="{{ $item->price }}">
                                        {{ $item->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label>Portions to Make</label>
                            <input type="number" id="portions" class="form-control" value="1" min="1">
                        </div>
                    </div>
                    
                    <div id="cost-breakdown" class="mt-4">
                        <!-- Dynamic cost breakdown will appear here -->
                    </div>
                    
                    <div class="row mt-4" id="summary-cards">
                        <div class="col-md-4">
                            <div class="card bg-primary text-white">
                                <div class="card-body">
                                    <h6>Total Cost</h6>
                                    <h3 id="total-cost">$0.00</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-success text-white">
                                <div class="card-body">
                                    <h6>Selling Price</h6>
                                    <h3 id="selling-price">$0.00</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-info text-white">
                                <div class="card-body">
                                    <h6>Profit Margin</h6>
                                    <h3 id="profit-margin">0%</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('menu-item-select').addEventListener('change', calculateCost);
document.getElementById('portions').addEventListener('input', calculateCost);

function calculateCost() {
    const menuItemId = document.getElementById('menu-item-select').value;
    const portions = document.getElementById('portions').value;
    
    fetch(`/api/menu-items/${menuItemId}/cost?portions=${portions}`)
        .then(response => response.json())
        .then(data => {
            let html = '<h6>Ingredient Breakdown:</h6>';
            html += '<table class="table table-sm">';
            html += '<thead><tr><th>Ingredient</th><th>Per Unit</th><th>Total</th></tr></thead>';
            html += '<tbody>';
            
            data.breakdown.forEach(item => {
                html += `<tr>
                    <td>${item.name}</td>
                    <td>${item.quantity} ${item.unit}</td>
                    <td>$${item.cost.toFixed(2)}</td>
                </tr>`;
            });
            
            html += `<tr class="font-weight-bold">
                <td colspan="2">Total</td>
                <td>$${data.total_cost.toFixed(2)}</td>
            </tr>`;
            html += '</tbody></table>';
            
            document.getElementById('cost-breakdown').innerHTML = html;
            document.getElementById('total-cost').textContent = '$' + data.total_cost.toFixed(2);
            document.getElementById('selling-price').textContent = '$' + data.selling_price.toFixed(2);
            document.getElementById('profit-margin').textContent = data.profit_margin.toFixed(1) + '%';
        });
}

calculateCost();
</script>
@endsection