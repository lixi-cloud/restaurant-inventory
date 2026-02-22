

<?php $__env->startSection('title', 'Reports - Restaurant Inventory'); ?>

<?php $__env->startSection('content'); ?>
<div class="row mb-4">
    <div class="col-md-12">
        <h2 class="text-white mb-4">
            <i class="fas fa-chart-bar me-2"></i>
            Reports Dashboard
        </h2>
    </div>
</div>

<div class="row">
    <!-- Daily Report Card -->
    <div class="col-md-6 col-lg-3 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <div class="stat-icon primary mb-3">
                    <i class="fas fa-calendar-day fa-2x"></i>
                </div>
                <h5 class="card-title">Daily Report</h5>
                <p class="card-text text-muted">View sales, orders, and ingredient usage for a specific day.</p>
                <a href="<?php echo e(route('reports.daily')); ?>" class="btn btn-primary">
                    <i class="fas fa-eye me-2"></i>
                    View Report
                </a>
            </div>
        </div>
    </div>

    <!-- Monthly Report Card -->
    <div class="col-md-6 col-lg-3 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <div class="stat-icon success mb-3">
                    <i class="fas fa-calendar-alt fa-2x"></i>
                </div>
                <h5 class="card-title">Monthly Report</h5>
                <p class="card-text text-muted">Monthly sales trends, category performance, and top items.</p>
                <a href="<?php echo e(route('reports.monthly')); ?>" class="btn btn-success">
                    <i class="fas fa-eye me-2"></i>
                    View Report
                </a>
            </div>
        </div>
    </div>

    <!-- Stock Report Card -->
    <div class="col-md-6 col-lg-3 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <div class="stat-icon warning mb-3">
                    <i class="fas fa-boxes fa-2x"></i>
                </div>
                <h5 class="card-title">Stock Report</h5>
                <p class="card-text text-muted">Current inventory levels, low stock alerts, and stock value.</p>
                <a href="<?php echo e(route('reports.stock')); ?>" class="btn btn-warning">
                    <i class="fas fa-eye me-2"></i>
                    View Report
                </a>
            </div>
        </div>
    </div>

    <!-- Profit & Loss Card -->
    <div class="col-md-6 col-lg-3 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <div class="stat-icon danger mb-3">
                    <i class="fas fa-chart-line fa-2x"></i>
                </div>
                <h5 class="card-title">Profit & Loss</h5>
                <p class="card-text text-muted">Revenue, food costs, expenses, and profit margins.</p>
                <a href="<?php echo e(route('reports.profit-loss')); ?>" class="btn btn-danger">
                    <i class="fas fa-eye me-2"></i>
                    View Report
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Quick Stats Row -->
<div class="row mt-2">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h6 class="mb-0">
                    <i class="fas fa-chart-pie me-2"></i>
                    Quick Stats (Last 30 Days)
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <?php
                        $last30Days = \Carbon\Carbon::now()->subDays(30);
                        $totalRevenue = \App\Models\Order::where('created_at', '>=', $last30Days)
                            ->where('status', 'delivered')
                            ->sum('total_amount');
                        $totalOrders = \App\Models\Order::where('created_at', '>=', $last30Days)->count();
                        $popularItem = \App\Models\MenuItem::withCount('orderItems')
                            ->orderBy('order_items_count', 'desc')
                            ->first();
                        $lowStockCount = \App\Models\Ingredient::whereRaw('current_stock <= minimum_stock')->count();
                    ?>

                    <div class="col-md-3">
                        <div class="text-center">
                            <h3 class="text-primary mb-0">$<?php echo e(number_format($totalRevenue, 2)); ?></h3>
                            <small class="text-muted">Total Revenue</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center">
                            <h3 class="text-success mb-0"><?php echo e($totalOrders); ?></h3>
                            <small class="text-muted">Total Orders</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center">
                            <h3 class="text-info mb-0"><?php echo e($popularItem?->name ?? 'N/A'); ?></h3>
                            <small class="text-muted">Most Popular Item</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center">
                            <h3 class="text-danger mb-0"><?php echo e($lowStockCount); ?></h3>
                            <small class="text-muted">Low Stock Items</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
.stat-icon {
    width: 80px;
    height: 80px;
    line-height: 80px;
    border-radius: 50%;
    margin: 0 auto;
    color: white;
}

.stat-icon.primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.stat-icon.success {
    background: linear-gradient(135deg, #84fab0 0%, #8fd3f4 100%);
}

.stat-icon.warning {
    background: linear-gradient(135deg, #f6d365 0%, #fda085 100%);
}

.stat-icon.danger {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
}

.card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
}
</style>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\nabin\OneDrive\Desktop\Nabin\Laravel\restaurant-inventory\resources\views/reports/index.blade.php ENDPATH**/ ?>