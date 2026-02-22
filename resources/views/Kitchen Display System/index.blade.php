@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <h2 class="mb-4">
                <i class="fas fa-utensils"></i> Kitchen Display System
                <span class="badge bg-primary" id="order-count"></span>
            </h2>
        </div>
    </div>
    
    <div class="row" id="kitchen-orders">
        <!-- Orders will be dynamically loaded here -->
    </div>
</div>

<script>
function loadKitchenOrders() {
    fetch('/api/kitchen/orders')
        .then(response => response.json())
        .then(orders => {
            let html = '';
            orders.forEach(order => {
                html += `
                    <div class="col-md-4 mb-3">
                        <div class="card order-card ${order.status}" data-order-id="${order.id}">
                            <div class="card-header bg-${order.status === 'urgent' ? 'danger' : 'primary'} text-white">
                                <h5>Order #${order.order_number}</h5>
                                <small>${order.time_ago}</small>
                            </div>
                            <div class="card-body">
                                <ul class="list-unstyled">
                                    ${order.items.map(item => `
                                        <li class="mb-2">
                                            <span class="badge bg-secondary">${item.quantity}x</span>
                                            ${item.name}
                                        </li>
                                    `).join('')}
                                </ul>
                                <button class="btn btn-success btn-sm mark-ready" onclick="markAsReady(${order.id})">
                                    <i class="fas fa-check"></i> Mark Ready
                                </button>
                            </div>
                        </div>
                    </div>
                `;
            });
            document.getElementById('kitchen-orders').innerHTML = html;
            document.getElementById('order-count').textContent = orders.length + ' Active Orders';
        });
}

function markAsReady(orderId) {
    fetch(`/api/kitchen/orders/${orderId}/ready`, { method: 'POST' })
        .then(() => {
            loadKitchenOrders();
        });
}

// Auto-refresh every 30 seconds
setInterval(loadKitchenOrders, 30000);
loadKitchenOrders();
</script>

<style>
.order-card {
    transition: all 0.3s ease;
    border: none;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.order-card.urgent {
    border-left: 5px solid #dc3545;
    animation: pulse 1s infinite;
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.02); }
    100% { transform: scale(1); }
}

.order-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
}
</style>
@endsection