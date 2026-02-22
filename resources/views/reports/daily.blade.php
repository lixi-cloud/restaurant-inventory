@extends('layouts.app')

@section('title', 'Daily Report - Restaurant Inventory')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="text-white mb-4">
            <i class="fas fa-calendar-day me-2"></i>
            Daily Report
        </h2>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('reports.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>
            Back to Reports
        </a>
        <button onclick="window.print()" class="btn btn-info">
            <i class="fas fa-print me-2"></i>
            Print Report
        </button>
    </div>
</div>

<!-- Date Selector -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('reports.daily') }}" method="GET" class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label">Select Date</label>
                        <input type="date" name="date" class="form-control" value="{{ $date->format('Y-m-d') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">&nbsp;</label>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-search me-2"></i>
                            View
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Summary Cards -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h6 class="text-white-50">Total Revenue</h6>
                <h3 class="text-white mb-0">${{ number_format($totalRevenue, 2) }}</h3>
                <small>{{ $date->format('F j, Y') }}</small>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h6 class="text-white-50">Total Orders</h6>
                <h3 class="text-white mb-0">{{ $totalOrders }}</h3>
                <small>{{ $date->format('F j, Y') }}</small>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-info text-white">
            <div class="card-body">
                <h6 class="text-white-50">Average Order Value</h6>
                <h3 class="text-white mb-0">${{ number_format($averageOrderValue, 2) }}</h3>
                <small>{{ $date->format('F j, Y') }}</small>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Orders List -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">Orders on {{ $date->format('F j, Y') }}</h6>
            </div>
            <div class="card-body">
                @if($orders->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Order #</th>
                                    <th>Customer</th>
                                    <th>Items</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($orders as $order)
                                    <tr>
                                        <td>{{ $order->order_number }}</td>
                                        <td>{{ $order->user->name }}</td>
                                        <td>{{ $order->items->sum('quantity') }}</td>
                                        <td>${{ number_format($order->total_amount, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted text-center mb-0">No orders on this date.</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Popular Items -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">Popular Items</h6>
            </div>
            <div class="card-body">
                @if($popularItems->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th>Quantity Sold</th>
                                    <th>Revenue</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($popularItems as $item)
                                    <tr>
                                        <td>{{ $item->name }}</td>
                                        <td>{{ $item->total_quantity }}</td>
                                        <td>${{ number_format($item->total_revenue, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted text-center mb-0">No items sold on this date.</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Ingredient Usage -->
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">Ingredient Usage</h6>
            </div>
            <div class="card-body">
                @if($ingredientUsage->count() > 0)
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Ingredient</th>
                                    <th>Total Used</th>
                                    <th>Times Used</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($ingredientUsage as $usage)
                                    <tr>
                                        <td>{{ $usage->name }}</td>
                                        <td>{{ $usage->total_used }} {{ $usage->unit }}</td>
                                        <td>{{ $usage->times_used }} orders</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted text-center mb-0">No ingredient usage on this date.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection