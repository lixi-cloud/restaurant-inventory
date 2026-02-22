

<?php $__env->startSection('title', 'Orders - Restaurant Inventory'); ?>

<?php $__env->startSection('content'); ?>
<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="text-white mb-4">
            <i class="fas fa-shopping-cart me-2"></i>
            Orders
        </h2>
    </div>
    <div class="col-md-6 text-end">
        <a href="<?php echo e(route('orders.create')); ?>" class="btn btn-primary">
            <i class="fas fa-plus-circle me-2"></i>
            Create New Order
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <?php if(session('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i>
                        <?php echo e(session('success')); ?>

                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if(session('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <?php echo e(session('error')); ?>

                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Filter Tabs -->
                <ul class="nav nav-tabs mb-4" id="orderTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="all-tab" data-bs-toggle="tab" data-bs-target="#all" type="button" role="tab">
                            <i class="fas fa-list me-2"></i>
                            All Orders (<?php echo e($orders->total()); ?>)
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="pending-tab" data-bs-toggle="tab" data-bs-target="#pending" type="button" role="tab">
                            <i class="fas fa-clock me-2"></i>
                            Pending (<?php echo e(\App\Models\Order::where('status', 'pending')->count()); ?>)
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="preparing-tab" data-bs-toggle="tab" data-bs-target="#preparing" type="button" role="tab">
                            <i class="fas fa-utensils me-2"></i>
                            Preparing (<?php echo e(\App\Models\Order::where('status', 'preparing')->count()); ?>)
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="delivered-tab" data-bs-toggle="tab" data-bs-target="#delivered" type="button" role="tab">
                            <i class="fas fa-check-circle me-2"></i>
                            Delivered (<?php echo e(\App\Models\Order::where('status', 'delivered')->count()); ?>)
                        </button>
                    </li>
                </ul>

                <div class="tab-content" id="orderTabsContent">
                    <!-- All Orders Tab -->
                    <div class="tab-pane fade show active" id="all" role="tabpanel">
                        <?php echo $__env->make('orders.partials.orders-table', ['orders' => $orders], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    </div>
                    
                    <!-- Pending Orders Tab -->
                    <div class="tab-pane fade" id="pending" role="tabpanel">
                        <?php
                            $pendingOrders = \App\Models\Order::with(['user', 'items.menuItem'])
                                ->where('status', 'pending')
                                ->latest()
                                ->get();
                        ?>
                        <?php echo $__env->make('orders.partials.orders-table', ['orders' => $pendingOrders], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    </div>
                    
                    <!-- Preparing Orders Tab -->
                    <div class="tab-pane fade" id="preparing" role="tabpanel">
                        <?php
                            $preparingOrders = \App\Models\Order::with(['user', 'items.menuItem'])
                                ->where('status', 'preparing')
                                ->latest()
                                ->get();
                        ?>
                        <?php echo $__env->make('orders.partials.orders-table', ['orders' => $preparingOrders], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    </div>
                    
                    <!-- Delivered Orders Tab -->
                    <div class="tab-pane fade" id="delivered" role="tabpanel">
                        <?php
                            $deliveredOrders = \App\Models\Order::with(['user', 'items.menuItem'])
                                ->where('status', 'delivered')
                                ->latest()
                                ->get();
                        ?>
                        <?php echo $__env->make('orders.partials.orders-table', ['orders' => $deliveredOrders], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
.nav-tabs .nav-link {
    color: #495057;
    font-weight: 500;
    border: none;
    padding: 10px 20px;
    margin-right: 5px;
    border-radius: 8px 8px 0 0;
}

.nav-tabs .nav-link:hover {
    background-color: #f8f9fa;
    border-color: transparent;
}

.nav-tabs .nav-link.active {
    color: #fff;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
}

.nav-tabs .nav-link.active i {
    color: #fff;
}

.tab-content {
    padding: 20px 0;
}

.badge {
    padding: 8px 12px;
    font-size: 12px;
    font-weight: 500;
}

.btn-sm {
    padding: 5px 10px;
    font-size: 12px;
}

.table td {
    vertical-align: middle;
}

/* Animation for tabs */
.tab-pane.fade {
    transition: opacity 0.3s ease;
}

/* Responsive design */
@media (max-width: 768px) {
    .nav-tabs {
        flex-wrap: wrap;
    }
    
    .nav-tabs .nav-link {
        margin-bottom: 5px;
        border-radius: 8px;
    }
    
    .table-responsive {
        font-size: 14px;
    }
    
    .btn-sm {
        padding: 3px 6px;
        font-size: 11px;
    }
}
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
// Initialize tooltips
var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl)
});

// Auto refresh for kitchen display (optional)
let autoRefresh = false;
let refreshInterval;

document.getElementById('preparing-tab')?.addEventListener('click', function() {
    if (!autoRefresh) {
        autoRefresh = true;
        refreshInterval = setInterval(function() {
            location.reload();
        }, 30000); // Refresh every 30 seconds
    }
});

document.getElementById('all-tab')?.addEventListener('click', function() {
    if (autoRefresh) {
        clearInterval(refreshInterval);
        autoRefresh = false;
    }
});

// Confirm before status update
document.querySelectorAll('.update-status-form').forEach(form => {
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        const status = this.querySelector('select[name="status"]').value;
        const orderNumber = this.dataset.order;
        
        if (status === 'delivered') {
            if (confirm('⚠️ WARNING: Marking as delivered will deduct ingredients from stock! This cannot be undone. Continue?')) {
                this.submit();
            }
        } else if (status === 'cancelled') {
            if (confirm('Are you sure you want to cancel this order?')) {
                this.submit();
            }
        } else {
            this.submit();
        }
    });
});
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\nabin\OneDrive\Desktop\Nabin\Laravel\restaurant-inventory\resources\views/orders/index.blade.php ENDPATH**/ ?>