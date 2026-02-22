@extends('layouts.app')

@section('title', 'Order Details - Restaurant Inventory')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="text-white mb-4">
            <i class="fas fa-file-invoice me-2"></i>
            Order Details: {{ $order->order_number }}
        </h2>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('orders.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>
            Back to Orders
        </a>
        @if($order->status != 'delivered' && $order->status != 'cancelled')
            <button type="button" 
                    class="btn btn-success" 
                    data-bs-toggle="modal" 
                    data-bs-target="#updateStatusModal">
                <i class="fas fa-edit me-2"></i>
                Update Status
            </button>
        @endif
        <button onclick="window.print()" class="btn btn-info">
            <i class="fas fa-print me-2"></i>
            Print
        </button>
    </div>
</div>

<div class="row">
    <!-- Order Information -->
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h6 class="mb-0">Order Information</h6>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <tr>
                        <th style="width: 40%">Order Number:</th>
                        <td><strong>{{ $order->order_number }}</strong></td>
                    </tr>
                    <tr>
                        <th>Status:</th>
                        <td>
                            @if($order->status == 'pending')
                                <span class="badge bg-warning text-dark">Pending</span>
                            @elseif($order->status == 'preparing')
                                <span class="badge bg-info">Preparing</span>
                            @elseif($order->status == 'delivered')
                                <span class="badge bg-success">Delivered</span>
                            @else
                                <span class="badge bg-danger">Cancelled</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Date:</th>
                        <td>{{ $order->created_at->format('F j, Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Customer:</th>
                        <td>{{ $order->user->name }}</td>
                    </tr>
                    <tr>
                        <th>Email:</th>
                        <td>{{ $order->user->email }}</td>
                    </tr>
                    <tr>
                        <th>Total Amount:</th>
                        <td><h4 class="text-primary mb-0">${{ number_format($order->total_amount, 2) }}</h4></td>
                    </tr>
                    @if($order->notes)
                    <tr>
                        <th>Notes:</th>
                        <td><em>"{{ $order->notes }}"</em></td>
                    </tr>
                    @endif
                </table>
            </div>
        </div>
    </div>

    <!-- Order Items -->
    <div class="col-md-8 mb-4">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h6 class="mb-0">Order Items</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>Item</th>
                                <th>Quantity</th>
                                <th>Unit Price</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                                <tr>
                                    <td>
                                        <strong>{{ $item->menuItem->name }}</strong>
                                        @if($item->menuItem->description)
                                            <br><small class="text-muted">{{ Str::limit($item->menuItem->description, 50) }}</small>
                                        @endif
                                    </td>
                                    <td class="text-center">{{ $item->quantity }}</td>
                                    <td>${{ number_format($item->price, 2) }}</td>
                                    <td><strong>${{ number_format($item->subtotal, 2) }}</strong></td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="3" class="text-end">Subtotal:</th>
                                <th>${{ number_format($order->total_amount, 2) }}</th>
                            </tr>
                            <tr>
                                <th colspan="3" class="text-end">Tax (0%):</th>
                                <th>$0.00</th>
                            </tr>
                            <tr>
                                <th colspan="3" class="text-end">Total:</th>
                                <th><h5 class="text-primary mb-0">${{ number_format($order->total_amount, 2) }}</h5></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Stock Movements (if delivered) -->
    @if($order->status == 'delivered' && $order->stockMovements->count() > 0)
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h6 class="mb-0">
                    <i class="fas fa-boxes me-2"></i>
                    Stock Movements (Ingredients Deducted)
                </h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm table-striped">
                        <thead>
                            <tr>
                                <th>Ingredient</th>
                                <th>Quantity Deducted</th>
                                <th>Stock Before</th>
                                <th>Stock After</th>
                                <th>Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->stockMovements as $movement)
                                <tr>
                                    <td>{{ $movement->ingredient->name }}</td>
                                    <td>{{ $movement->quantity }} {{ $movement->ingredient->unit }}</td>
                                    <td>{{ $movement->stock_before }} {{ $movement->ingredient->unit }}</td>
                                    <td>{{ $movement->stock_after }} {{ $movement->ingredient->unit }}</td>
                                    <td>{{ $movement->created_at->format('H:i:s') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

<!-- Update Status Modal -->
@if($order->status != 'delivered' && $order->status != 'cancelled')
<div class="modal fade" id="updateStatusModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title">Update Order Status</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('orders.update-status', $order) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Current Status</label>
                        <input type="text" class="form-control" value="{{ ucfirst($order->status) }}" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">New Status</label>
                        <select name="status" class="form-control" required>
                            <option value="">Select Status</option>
                            @if($order->status == 'pending')
                                <option value="preparing">Preparing</option>
                            @endif
                            @if($order->status == 'preparing')
                                <option value="delivered">Delivered</option>
                            @endif
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                    @if($order->status == 'preparing')
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Warning:</strong> Marking as delivered will deduct ingredients from stock!
                            <br>
                            <small>This action cannot be undone.</small>
                        </div>
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Status</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

@push('styles')
<style>
@media print {
    .navbar, .footer, .btn, .modal, .sidebar {
        display: none !important;
    }
    .card {
        border: none !important;
        box-shadow: none !important;
    }
    .text-white {
        color: black !important;
    }
}
</style>
@endpush
@endsection