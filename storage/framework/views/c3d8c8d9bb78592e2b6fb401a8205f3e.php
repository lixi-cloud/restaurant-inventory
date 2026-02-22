

<?php $__env->startSection('title', 'Ingredients - Restaurant Inventory'); ?>

<?php $__env->startSection('content'); ?>
<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="text-white mb-4">
            <i class="fas fa-boxes me-2"></i>
            Ingredients
        </h2>
    </div>
    <div class="col-md-6 text-end">
        <a href="<?php echo e(route('ingredients.create')); ?>" class="btn btn-primary">
            <i class="fas fa-plus-circle me-2"></i>
            Add New Ingredient
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <?php if(session('success')): ?>
                    <div class="alert alert-success"><?php echo e(session('success')); ?></div>
                <?php endif; ?>

                <?php if(session('error')): ?>
                    <div class="alert alert-danger"><?php echo e(session('error')); ?></div>
                <?php endif; ?>

                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Unit</th>
                                <th>Current Stock</th>
                                <th>Min Stock</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $ingredients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ingredient): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr class="<?php echo e($ingredient->isLowStock() ? 'table-warning' : ''); ?>">
                                    <td><?php echo e($ingredient->id); ?></td>
                                    <td><?php echo e($ingredient->name); ?></td>
                                    <td><?php echo e($ingredient->unit); ?></td>
                                    <td><?php echo e($ingredient->current_stock); ?></td>
                                    <td><?php echo e($ingredient->minimum_stock); ?></td>
                                    <td>
                                        <?php if($ingredient->isLowStock()): ?>
                                            <span class="badge bg-danger">Low Stock</span>
                                        <?php else: ?>
                                            <span class="badge bg-success">Good</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <button type="button" 
                                                class="btn btn-sm btn-success" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#addStockModal<?php echo e($ingredient->id); ?>">
                                            <i class="fas fa-plus"></i> Add Stock
                                        </button>
                                        <a href="<?php echo e(route('ingredients.edit', $ingredient)); ?>" 
                                           class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="<?php echo e(route('ingredients.destroy', $ingredient)); ?>" 
                                              method="POST" 
                                              class="d-inline delete-form">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>

                                <!-- Add Stock Modal -->
                                <div class="modal fade" id="addStockModal<?php echo e($ingredient->id); ?>" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Add Stock: <?php echo e($ingredient->name); ?></h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <form action="<?php echo e(route('ingredients.add-stock', $ingredient)); ?>" method="POST">
                                                <?php echo csrf_field(); ?>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label class="form-label">Current Stock</label>
                                                        <input type="text" class="form-control" value="<?php echo e($ingredient->current_stock); ?> <?php echo e($ingredient->unit); ?>" readonly>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Quantity to Add</label>
                                                        <input type="number" step="0.01" name="quantity" class="form-control" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Reason</label>
                                                        <input type="text" name="reason" class="form-control" placeholder="e.g., Weekly delivery" required>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                    <button type="submit" class="btn btn-success">Add Stock</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <i class="fas fa-boxes fa-3x mb-3 text-muted"></i>
                                        <p class="text-muted">No ingredients found. Click "Add New Ingredient" to create one.</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    <?php echo e($ingredients->links()); ?>

                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\nabin\OneDrive\Desktop\Nabin\Laravel\restaurant-inventory\resources\views/ingredients/index.blade.php ENDPATH**/ ?>