@extends('layouts.app')

@section('title', 'Dashboard - Restaurant Inventory')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <h2 class="text-white mb-4">
            <i class="fas fa-chart-line me-2"></i>
            Dashboard
        </h2>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="stat-card animate__animated animate__fadeInUp" style="animation-delay: 0.1s">
            <div class="stat-icon primary">
                <i class="fas fa-tags"></i>
            </div>
            <div class="stat-number">{{ $totalCategories }}</div>
            <div class="stat-label">Categories</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card animate__animated animate__fadeInUp" style="animation-delay: 0.2s">
            <div class="stat-icon success">
                <i class="fas fa-pizza-slice"></i>
            </div>
            <div class="stat-number">{{ $totalMenuItems }}</div>
            <div class="stat-label">Menu Items</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card animate__animated animate__fadeInUp" style="animation-delay: 0.3s">
            <div class="stat-icon warning">
                <i class="fas fa-boxes"></i>
            </div>
            <div class="stat-number">{{ $totalIngredients }}</div>
            <div class="stat-label">Ingredients</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card animate__animated animate__fadeInUp" style="animation-delay: 0.4s">
            <div class="stat-icon danger">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <div class="stat-number">{{ $totalOrders }}</div>
            <div class="stat-label">Orders</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card animate__animated animate__fadeInLeft">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-clock me-2"></i>
                    Recent Orders
                </h5>
                <a href="{{ route('orders.index') }}" class="btn btn-sm btn-primary">
                    View All <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Customer</th>
                                <th>Amount</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentOrders as $order)
                                <tr>
                                    <td>{{ $order->order_number }}</td>
                                    <td>{{ $order->user->name }}</td>
                                    <td>${{ number_format($order->total_amount, 2) }}</td>
                                    <td>
                                        <span class="badge badge-{{ $order->status === 'delivered' ? 'success' : ($order->status === 'pending' ? 'warning' : 'danger') }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center">No recent orders</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card animate__animated animate__fadeInRight">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Low Stock Alert
                </h5>
                <a href="{{ route('ingredients.index') }}" class="btn btn-sm btn-primary">
                    Manage Stock <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Ingredient</th>
                                <th>Current Stock</th>
                                <th>Min Stock</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($lowStockIngredients as $ingredient)
                                <tr>
                                    <td>{{ $ingredient->name }}</td>
                                    <td>{{ $ingredient->current_stock }} {{ $ingredient->unit }}</td>
                                    <td>{{ $ingredient->minimum_stock }} {{ $ingredient->unit }}</td>
                                    <td>
                                        <span class="badge badge-danger">
                                            <i class="fas fa-exclamation-circle me-1"></i> Low Stock
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center">All ingredients are well stocked</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-12">
        <div class="card animate__animated animate__fadeInUp">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-chart-bar me-2"></i>
                    Stock Movements
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Ingredient</th>
                                <th>Type</th>
                                <th>Quantity</th>
                                <th>Reason</th>
                                <th>By</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentStockMovements as $movement)
                                <tr>
                                    <td>{{ $movement->created_at->format('Y-m-d H:i') }}</td>
                                    <td>{{ $movement->ingredient->name }}</td>
                                    <td>
                                        <span class="badge badge-{{ $movement->type === 'manual_add' ? 'success' : 'danger' }}">
                                            {{ str_replace('_', ' ', ucfirst($movement->type)) }}
                                        </span>
                                    </td>
                                    <td>{{ $movement->quantity }} {{ $movement->ingredient->unit }}</td>
                                    <td>{{ $movement->reason }}</td>
                                    <td>{{ $movement->creator->name }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">No stock movements</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection