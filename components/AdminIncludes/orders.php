<?php
$orders = mysqli_query($connection, "
SELECT * FROM view_orders ORDER BY order_date DESC
");

$order_count = mysqli_num_rows($orders); 
?>
<div id="orders" style="display: none;" class="section mb-5">
    <div class="card">
        <h4 class="section-title mb-3">Orders (<?= $order_count ?>)</h4>

        <div class="table-wrapper">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Total Amount</th>
                        <th>Status</th>
                        <th>Order Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // استخدام view_orders
                    
                    
                    if ($order_count === 0) {
                    ?>
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <div class="mb-4">
                                    <i class="fas fa-shopping-cart fa-4x text-muted"></i>
                                </div>
                                <h5 class="text-muted mb-2">No Orders Yet</h5>
                                <p class="text-muted">Orders will appear here once customers start placing them.</p>
                            </td>
                        </tr>
                    <?php
                    } else {
                        while ($order = mysqli_fetch_assoc($orders)) {
                            $status = $order['Ostatus'];
                            // Map PHP status to CSS class name directly
                            $statusClass = strtolower($status);
                            if (!in_array($statusClass, ['pending', 'delivered', 'cancelled'])) {
                                $statusClass = 'default';
                            }
                    ?>
                        <tr id="order-<?= $order['order_id'] ?>">
                            <td>#<?= htmlspecialchars($order['order_id']) ?></td>
                            <td><?= htmlspecialchars($order['customer_name']) ?></td>
                            <td><?= htmlspecialchars($order['email']) ?></td>
                            <td><?= htmlspecialchars($order['phone']) ?></td>
                            <td><strong>$<?= number_format($order['total_amount'], 2) ?></strong></td>
                            <td><span class="status-badge <?= htmlspecialchars($statusClass) ?>"><?= htmlspecialchars($status) ?></span></td>
                            <td><?= date('d/m/Y h:i A', strtotime($order['order_date'])) ?></td>
                            <td>
                                <button class="btn btn-edit btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editOrderModal<?= $order['order_id'] ?>">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <a href="?delete_order=<?= $order['order_id'] ?>"
                                    onclick="return confirm('Are you sure you want to delete this order?')"
                                    class="btn-delete">Delete</a>
                            </td>
                        </tr>

                        <!-- Edit Order Modal -->
                        <div class="modal fade" id="editOrderModal<?= $order['order_id'] ?>" tabindex="-1" aria-labelledby="editOrderModalLabel<?= $order['order_id'] ?>" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="editOrderModalLabel<?= $order['order_id'] ?>">
                                            <i class="fas fa-edit"></i> Edit Order #<?= $order['order_id'] ?>
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    
                                    <form method="POST" action="controllers/AdminControllers/edit_order.php">
                                        <input type="hidden" name="order_id" value="<?= $order['order_id'] ?>">
                                        
                                        <div class="modal-body">
                                            <!-- Order Status -->
                                            <div class="mb-3">
                                                <label for="Ostatus<?= $order['order_id'] ?>" class="form-label">
                                                    <i class="fas fa-flag"></i> Order Status
                                                </label>
                                                <select id="Ostatus<?= $order['order_id'] ?>" 
                                                        name="Ostatus" 
                                                        class="form-select" 
                                                        <?= ($status !== 'Pending') ? 'disabled' : '' ?> 
                                                        required>
                                                    <option value="Pending" <?= $status === 'Pending' ? 'selected' : '' ?>>
                                                        <i class="fas fa-clock"></i> Pending
                                                    </option>
                                                    <option value="Delivered" <?= $status === 'Delivered' ? 'selected' : '' ?>>
                                                        <i class="fas fa-check-circle"></i> Delivered
                                                    </option>
                                                    <option value="Cancelled" <?= $status === 'Cancelled' ? 'selected' : '' ?>>
                                                        <i class="fas fa-times-circle"></i> Cancelled
                                                    </option>
                                                </select>
                                                
                                                <?php if ($status !== 'Pending') { ?>
                                                    <div class="form-text text-muted">
                                                        <i class="fas fa-info-circle"></i> Status cannot be changed once order is <?= strtolower($status) ?>.
                                                    </div>
                                                <?php } else { ?>
                                                    <div class="form-text text-success">
                                                        <i class="fas fa-edit"></i> You can update this order status.
                                                    </div>
                                                <?php } ?>
                                            </div>

                                            <!-- Current Status Badge -->
                                            <div class="mb-3">
                                                <label class="form-label">Current Status</label>
                                                <div>
                                                    <?php
                                                    $badge_class = '';
                                                    $icon = '';
                                                    switch(strtolower($status)) {
                                                        case 'pending':
                                                            $badge_class = 'bg-warning text-dark';
                                                            $icon = 'fas fa-clock';
                                                            break;
                                                        case 'delivered':
                                                            $badge_class = 'bg-success';
                                                            $icon = 'fas fa-check-circle';
                                                            break;
                                                        case 'cancelled':
                                                            $badge_class = 'bg-danger';
                                                            $icon = 'fas fa-times-circle';
                                                            break;
                                                        default:
                                                            $badge_class = 'bg-secondary';
                                                            $icon = 'fas fa-question-circle';
                                                    }
                                                    ?>
                                                    <span class="badge <?= $badge_class ?> fs-6">
                                                        <i class="<?= $icon ?>"></i> <?= $status ?>
                                                    </span>
                                                </div>
                                            </div>
                                            
                                            <!-- Order Details Card -->
                                            <div class="card bg-light">
                                                <div class="card-body">
                                                    <h6 class="card-title text-muted mb-3">
                                                        <i class="fas fa-info-circle"></i> Order Details
                                                    </h6>
                                                    <div class="row">
                                                        <div class="col-12 mb-2">
                                                            <small class="text-muted">Customer:</small><br>
                                                            <strong><?= htmlspecialchars($order['customer_name']) ?></strong>
                                                        </div>
                                                        
                                                        <div class="col-6">
                                                            <small class="text-muted">Email:</small><br>
                                                            <strong><?= htmlspecialchars($order['email']) ?></strong>
                                                        </div>
                                                        
                                                        <div class="col-6">
                                                            <small class="text-muted">Phone:</small><br>
                                                            <strong><?= htmlspecialchars($order['phone']) ?></strong>
                                                        </div>
                                                        
                                                        <div class="col-6 mt-2">
                                                            <small class="text-muted">Order Date:</small><br>
                                                            <strong><?= date("M d, Y", strtotime($order['order_date'])) ?></strong>
                                                        </div>
                                                        
                                                        <div class="col-6 mt-2">
                                                            <small class="text-muted">Order Time:</small><br>
                                                            <strong><?= date("h:i A", strtotime($order['order_date'])) ?></strong>
                                                        </div>
                                                        
                                                        <div class="col-12 mt-2">
                                                            <small class="text-muted">Total Amount:</small><br>
                                                            <strong class="text-success fs-5">$<?= number_format($order['total_amount'], 2) ?></strong>
                                                        </div>
                                                        
                                                        <?php if (isset($order['address'])) { ?>
                                                        <div class="col-12 mt-2">
                                                            <small class="text-muted">Delivery Address:</small><br>
                                                            <strong><?= htmlspecialchars($order['address']) ?></strong>
                                                        </div>
                                                        <?php } ?>
                                                        
                                                        <?php if (isset($order['notes'])) { ?>
                                                        <div class="col-12 mt-2">
                                                            <small class="text-muted">Order Notes:</small><br>
                                                            <strong><?= htmlspecialchars($order['notes']) ?></strong>
                                                        </div>
                                                        <?php } ?>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Status Change Warning -->
                                            <?php if ($status === 'Pending') { ?>
                                                <div class="alert alert-warning mt-3" role="alert">
                                                    <i class="fas fa-exclamation-triangle"></i>
                                                    <strong>Note:</strong> Once you change the status from "Pending", you won't be able to modify it again.
                                                </div>
                                            <?php } ?>
                                        </div>
                                        
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                <i class="fas fa-times"></i> Cancel
                                            </button>
                                            <button type="submit" class="btn btn-primary" <?= ($status !== 'Pending') ? 'disabled' : '' ?>>
                                                <i class="fas fa-save"></i> Save Changes
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php 
                        }
                    } 
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>