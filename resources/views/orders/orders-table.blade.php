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
            @forelse($orders as $order)
                <tr>
                    <td>
                        <strong>{{ $order->order_number }}</strong>
                    </td>
                    <td>{{ $order->user->name }}</td>
                    <td>
                        @foreach($order->items as $item)
                            <div>{{ $item->quantity }}x {{ $item->menuItem->name }}</div>
                        @endforeach
                    </td>
                    <td>${{ number_format($order->total_amount, 2) }}</td>
                    <td>
                        @if($order->status == 'pending')
                            <span class="badge bg-warning text-dark">Pending</span>
                        @elseif($order->status == 'preparing')
                            <span class="badge bg-info">Preparing</span>
                        @elseif($order->status == 'delivered')
                            <span class="badge bg-success">Delivered</span>
                        @elseif($order->status == 'cancelled')
                            <span class="badge bg-danger">Cancelled</span>
                        @endif
                    </td>
                    <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
                    <td>
                        <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-info">
                            <i class="fas fa-eye"></i>
                        </a>
                        @if($order->status != 'delivered' && $order->status != 'cancelled')
                            <button type="button" 
                                    class="btn btn-sm btn-success" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#updateStatusModal{{ $order->id }}">
                                <i class="fas fa-truck"></i>
                            </button>
                        @endif
                    </td>
                </tr>

                <!-- Update Status Modal -->
                @if($order->status != 'delivered' && $order->status != 'cancelled')
                    <div class="modal fade" id="updateStatusModal{{ $order->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Update Order Status: {{ $order->order_number }}</h5>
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
            @empty
                <tr>
                    <td colspan="7" class="text-center py-4">
                        <i class="fas fa-shopping-cart fa-3x mb-3 text-muted"></i>
                        <p class="text-muted">No orders found. Click "Create New Order" to start.</p>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $orders->links() }}
</div>