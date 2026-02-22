<?php if($orders->count() > 0): ?>
<div class="table-responsive">
    <table class="table table-hover">
        <thead>
            <tr>
                <th>Order #</th>
                <th>Customer</th>
                <th>Items</th>
                <th>Total</th>
                <th>Status</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td>
                        <strong>#<?php echo e($order->order_number); ?></strong>
                    </td>
                    <td>
                        <i class="fas fa-user-circle me-1 text-muted"></i>
                        <?php echo e($order->user->name); ?>

                    </td>
                    <td>
                        <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="mb-1">
                                <span class="badge bg-secondary"><?php echo e($item->quantity); ?>x</span>
                                <?php echo e($item->menuItem->name); ?>

                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </td>
                    <td>
                        <strong>$<?php echo e(number_format($order->total_amount, 2)); ?></strong>
                    </td>
                    <td>
                        <?php if($order->status == 'pending'): ?>
                            <span class="badge bg-warning text-dark">
                                <i class="fas fa-clock me-1"></i> Pending
                            </span>
                        <?php elseif($order->status == 'preparing'): ?>
                            <span class="badge bg-info">
                                <i class="fas fa-utensils me-1"></i> Preparing
                            </span>
                        <?php elseif($order->status == 'delivered'): ?>
                            <span class="badge bg-success">
                                <i class="fas fa-check-circle me-1"></i> Delivered
                            </span>
                        <?php elseif($order->status == 'cancelled'): ?>
                            <span class="badge bg-danger">
                                <i class="fas fa-times-circle me-1"></i> Cancelled
                            </span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <i class="fas fa-calendar-alt me-1 text-muted"></i>
                        <?php echo e($order->created_at->format('M d, Y')); ?>

                        <br>
                        <small class="text-muted">
                            <i class="fas fa-clock me-1"></i>
                            <?php echo e($order->created_at->format('h:i A')); ?>

                        </small>
                    </td>
                    <td>
                        <div class="btn-group" role="group">
                            <a href="<?php echo e(route('orders.show', $order)); ?>" 
                               class="btn btn-sm btn-info" 
                               data-bs-toggle="tooltip" 
                               title="View Details">
                                <i class="fas fa-eye"></i>
                            </a>
                            
                            <?php if($order->status != 'delivered' && $order->status != 'cancelled'): ?>
                                <button type="button" 
                                        class="btn btn-sm btn-success" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#updateStatusModal<?php echo e($order->id); ?>"
                                        data-bs-toggle="tooltip" 
                                        title="Update Status">
                                    <i class="fas fa-truck"></i>
                                </button>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
</div>

<!-- Pagination -->
<?php if($orders instanceof \Illuminate\Pagination\LengthAwarePaginator): ?>
<div class="d-flex justify-content-between align-items-center mt-4">
    <div class="text-muted">
        Showing <?php echo e($orders->firstItem()); ?> to <?php echo e($orders->lastItem()); ?> of <?php echo e($orders->total()); ?> orders
    </div>
    <div>
        <?php echo e($orders->links()); ?>

    </div>
</div>
<?php endif; ?>

<!-- Status Update Modals -->
<?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php if($order->status != 'delivered' && $order->status != 'cancelled'): ?>
        <div class="modal fade" id="updateStatusModal<?php echo e($order->id); ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title">
                            <i class="fas fa-truck me-2"></i>
                            Update Order Status: #<?php echo e($order->order_number); ?>

                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="<?php echo e(route('orders.update-status', $order)); ?>" method="POST" class="update-status-form" data-order="<?php echo e($order->order_number); ?>">
                        <?php echo csrf_field(); ?>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Current Status</label>
                                <div class="p-2 bg-light rounded">
                                    <?php if($order->status == 'pending'): ?>
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    <?php elseif($order->status == 'preparing'): ?>
                                        <span class="badge bg-info">Preparing</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">New Status</label>
                                <select name="status" class="form-select" required>
                                    <option value="">Select New Status</option>
                                    <?php if($order->status == 'pending'): ?>
                                        <option value="preparing">Preparing</option>
                                    <?php endif; ?>
                                    <?php if($order->status == 'preparing'): ?>
                                        <option value="delivered">Delivered</option>
                                    <?php endif; ?>
                                    <option value="cancelled">Cancelled</option>
                                </select>
                            </div>
                            
                            <?php if($order->status == 'preparing'): ?>
                                <div class="alert alert-warning">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    <strong>Warning:</strong> Marking as delivered will:
                                    <ul class="mt-2 mb-0">
                                        <li>Deduct ingredients from stock</li>
                                        <li>Record stock movement history</li>
                                        <li>This action cannot be undone</li>
                                    </ul>
                                </div>
                            <?php endif; ?>
                            
                            <?php if($order->status == 'pending'): ?>
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle me-2"></i>
                                    Order will move to kitchen for preparation.
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                <i class="fas fa-times me-2"></i>
                                Cancel
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>
                                Update Status
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php endif; ?>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

<?php else: ?>
    <div class="text-center py-5">
        <div class="mb-4">
            <i class="fas fa-shopping-cart fa-5x text-muted opacity-50"></i>
        </div>
        <h4 class="text-muted mb-3">No Orders Found</h4>
        <p class="text-muted mb-4">There are no orders in this category yet.</p>
        <a href="<?php echo e(route('orders.create')); ?>" class="btn btn-primary btn-lg">
            <i class="fas fa-plus-circle me-2"></i>
            Create Your First Order
        </a>
    </div>
<?php endif; ?><?php /**PATH C:\Users\nabin\OneDrive\Desktop\Nabin\Laravel\restaurant-inventory\resources\views/orders/partials/orders-table.blade.php ENDPATH**/ ?>