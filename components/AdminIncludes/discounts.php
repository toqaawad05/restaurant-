<?php
// Helper function to generate role options
function getRoleOptions($connection, $selectedId = null) {
    $html = '<option value="">No Role Restriction</option>';
    $result = mysqli_query($connection, "SELECT * FROM view_roles");
    while ($role = mysqli_fetch_assoc($result)) {
        $selected = ($role['role_id'] == $selectedId) ? 'selected' : '';
        $html .= "<option value='{$role['role_id']}' $selected>{$role['Rname']}</option>";
    }
    return $html;
}

// Discount data handling
// $discounts = mysqli_query($connection, "
//     SELECT d.*, r.Rname,
//            (SELECT COUNT(*) FROM DiscountUsage du WHERE du.discount_id = d.discount_id) as usage_count
//     FROM Discount d
//     LEFT JOIN Roles r ON d.role_id = r.role_id
//     ORDER BY d.created_at DESC
// ");
$discounts = mysqli_query($connection, "
    SELECT * from discount_management_view
    ORDER BY created_at DESC
");
?>

<div id="discounts" style="display: none;" class="section">
<div class="card">
    <h4 class="section-title">Add New Discount</h4>
    
    <div class="card">
    <form action="controllers/AdminControllers/add_discount.php" method="POST" class="form">
        <div class="form-row">
        <div class="form-col">
            <div class="input-group">
            <input type="text" name="discount_code" placeholder="Discount Code" class="input" required>
            </div>
        </div>
        <div class="form-col">
            <select name="discount_type" class="input" required onchange="toggleDiscountType(this)">
                <option value="">Select Type</option>
                <option value="percentage">Percentage</option>
                <option value="fixed">Fixed Amount</option>
            </select>
        </div>
        <div class="form-col">
            <div class="input-group" id="percentage_input" style="display: none;">
            <input type="number" step="0.01" name="discount_percentage" placeholder="Percentage %" class="input" min="0" max="100">
            </div>
            <div class="input-group" id="fixed_input" style="display: none;">
            <input type="number" step="0.01" name="discount_value" placeholder="Fixed Amount $" class="input" min="0">
            </div>
        </div>
        </div>

        <div class="form-row mt-2">
        <div class="form-col">
            <label class="input-label">Start Date</label>
            <input type="datetime-local" name="Dstart_date" class="input" required>
        </div>
        <div class="form-col">
            <label class="input-label">End Date</label>
            <input type="datetime-local" name="Dend_date" class="input" required>
        </div>
        <div class="form-col">
            <input type="number" step="0.01" name="minimum_order_amount" placeholder="Min Order Amount $" class="input" value="">
        </div>
        </div>

        <div class="form-row mt-2">
        <div class="form-col">
            <input type="number" step="0.01" name="maximum_discount" placeholder="Max Discount Amount $" class="input">
        </div>
        <div class="form-col">
            <input type="number" name="usage_limit" placeholder="Total Usage Limit" class="input" value="" min="">
        </div>
        <div class="form-col">
            <input type="number" name="usage_per_user" placeholder="Usage Per User" class="input" value="" min="">
        </div>
        </div>

        <div class="form-row mt-2">
        <div class="form-col">
            <select name="role_id" class="input">
            <?= getRoleOptions($connection) ?>
            </select>
        </div>
        <div class="form-col">
            <select name="Dstatus" class="input" required>
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
            </select>
        </div>
        </div>

        <div class="form-row mt-2">
        <div class="form-col">
            <textarea name="Ddescription" placeholder="Description" class="input"></textarea>
        </div>
        </div>

        <div class="form-row mt-3">
        <div class="form-col">
            <button type="submit" class="custom-btn primary">Add Discount</button>
        </div>
        </div>
    </form>
    </div>

    <h4 class="section-subtitle mt-4">Discounts (<?= mysqli_num_rows($discounts) ?>)</h4>
    
    <div class="table-wrapper">
    <table class="custom-table">
        <thead>
        <tr>
            <th>ID</th>
            <th>Code</th>
            <th>Type</th>
            <th>Value</th>
            <th>Start Date</th>
            <th>End Date</th>
            <th>Min Order</th>
            <th>Usage</th>
            <th>Role</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        <?php $count = 1;   
        while ($discount = mysqli_fetch_assoc($discounts)): ?>
        <tr id="discount-<?= $discount['discount_id'] ?>">
            <td><?= $count++ ?></td>
            <td><strong><?= htmlspecialchars($discount['discount_code']) ?></strong></td>
            <td><?= ucfirst($discount['discount_type']) ?></td>
            <td>
                <?php if ($discount['discount_type'] == 'percentage'): ?>
                    <?= $discount['discount_percentage'] ?>%
                <?php else: ?>
                    $<?= number_format($discount['discount_value'], 2) ?>
                <?php endif; ?>
            </td>
            <td><?= date('M j, Y H:i', strtotime($discount['Dstart_date'])) ?></td>
            <td><?= date('M j, Y H:i', strtotime($discount['Dend_date'])) ?></td>
            <td>$<?= number_format($discount['minimum_order_amount'], 2) ?></td>
            <td><?= $discount['usage_count'] ?>/<?= $discount['usage_limit'] ?></td>
            <td><?= $discount['role_name'] ?: 'All Users' ?></td>
            <td>
                <span class="status-badge <?= $discount['Dstatus'] == 'active' ? 'active' : 'inactive' ?>">
                    <?= ucfirst($discount['Dstatus']) ?>
                </span>
            </td>
            <td>
            <button class="btn btn-edit btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editDiscountModal<?= $discount['discount_id'] ?>">
                <i class="fas fa-edit"></i> Edit
            </button>
            <a href="?delete_discount=<?= $discount['discount_id'] ?>" 
                onclick="return confirm('Are you sure you want to delete this discount?')" 
                class="btn btn-danger btn-sm">
                <i class="fas fa-trash"></i> Delete
            </a>
            </td>
        </tr>

        <!-- Bootstrap Modal -->
        <div class="modal fade" id="editDiscountModal<?= $discount['discount_id'] ?>" tabindex="-1" aria-labelledby="editDiscountModalLabel<?= $discount['discount_id'] ?>" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editDiscountModalLabel<?= $discount['discount_id'] ?>">
                            <i class="fas fa-percent"></i> Edit Discount #<?= $discount['discount_id'] ?>
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    
                    <form method="POST" action="controllers/AdminControllers/edit_discount.php">
                        <div class="modal-body">
                            <input type="hidden" name="discount_id" value="<?= $discount['discount_id'] ?>">
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="discount_code_<?= $discount['discount_id'] ?>" class="form-label">
                                            <i class="fas fa-tag"></i> Discount Code
                                        </label>
                                        <input type="text" id="discount_code_<?= $discount['discount_id'] ?>" 
                                               name="discount_code" class="form-control" 
                                               value="<?= htmlspecialchars($discount['discount_code']) ?>" required>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="discount_type_<?= $discount['discount_id'] ?>" class="form-label">
                                            <i class="fas fa-list"></i> Discount Type
                                        </label>
                                        <select id="discount_type_<?= $discount['discount_id'] ?>" name="discount_type" 
                                                class="form-select" required 
                                                onchange="toggleEditDiscountType(this, <?= $discount['discount_id'] ?>)">
                                            <option value="percentage" <?= $discount['discount_type'] == 'percentage' ? 'selected' : '' ?>>Percentage</option>
                                            <option value="fixed" <?= $discount['discount_type'] == 'fixed' ? 'selected' : '' ?>>Fixed Amount</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3" id="edit_percentage_input_<?= $discount['discount_id'] ?>" 
                                         style="display: <?= $discount['discount_type'] == 'percentage' ? 'block' : 'none' ?>;">
                                        <label for="discount_percentage_<?= $discount['discount_id'] ?>" class="form-label">
                                            <i class="fas fa-percentage"></i> Percentage
                                        </label>
                                        <div class="input-group">
                                            <input type="number" id="discount_percentage_<?= $discount['discount_id'] ?>" 
                                                   step="0.01" name="discount_percentage" class="form-control" 
                                                   min="0" max="100" value="<?= $discount['discount_percentage'] ?>">
                                            <span class="input-group-text">%</span>
                                        </div>
                                    </div>

                                    <div class="mb-3" id="edit_fixed_input_<?= $discount['discount_id'] ?>" 
                                         style="display: <?= $discount['discount_type'] == 'fixed' ? 'block' : 'none' ?>;">
                                        <label for="discount_value_<?= $discount['discount_id'] ?>" class="form-label">
                                            <i class="fas fa-dollar-sign"></i> Fixed Amount
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text">$</span>
                                            <input type="number" id="discount_value_<?= $discount['discount_id'] ?>" 
                                                   step="0.01" name="discount_value" class="form-control" 
                                                   min="0" value="<?= $discount['discount_value'] ?>">
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="Dstatus_<?= $discount['discount_id'] ?>" class="form-label">
                                            <i class="fas fa-toggle-on"></i> Status
                                        </label>
                                        <select id="Dstatus_<?= $discount['discount_id'] ?>" name="Dstatus" 
                                                class="form-select" required>
                                            <option value="active" <?= strtolower($discount['Dstatus']) == 'active' ? 'selected' : '' ?>>Active</option>
                                            <option value="inactive" <?= strtolower($discount['Dstatus']) == 'inactive' ? 'selected' : '' ?>>Inactive</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="Dstart_date_<?= $discount['discount_id'] ?>" class="form-label">
                                            <i class="fas fa-calendar-alt"></i> Start Date
                                        </label>
                                        <input type="datetime-local" id="Dstart_date_<?= $discount['discount_id'] ?>" 
                                               name="Dstart_date" class="form-control"
                                               value="<?= date('Y-m-d\TH:i', strtotime($discount['Dstart_date'])) ?>" required>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="Dend_date_<?= $discount['discount_id'] ?>" class="form-label">
                                            <i class="fas fa-calendar-times"></i> End Date
                                        </label>
                                        <input type="datetime-local" id="Dend_date_<?= $discount['discount_id'] ?>" 
                                               name="Dend_date" class="form-control"
                                               value="<?= date('Y-m-d\TH:i', strtotime($discount['Dend_date'])) ?>" required>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="minimum_order_amount_<?= $discount['discount_id'] ?>" class="form-label">
                                            <i class="fas fa-shopping-cart"></i> Minimum Order Amount
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text">$</span>
                                            <input type="number" id="minimum_order_amount_<?= $discount['discount_id'] ?>" 
                                                   step="0.01" name="minimum_order_amount" class="form-control"
                                                   value="<?= $discount['minimum_order_amount'] ?>">
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="maximum_discount_<?= $discount['discount_id'] ?>" class="form-label">
                                            <i class="fas fa-hand-holding-usd"></i> Maximum Discount
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text">$</span>
                                            <input type="number" id="maximum_discount_<?= $discount['discount_id'] ?>" 
                                                   step="0.01" name="maximum_discount" class="form-control"
                                                   value="<?= $discount['maximum_discount'] ?>">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="usage_limit_<?= $discount['discount_id'] ?>" class="form-label">
                                            <i class="fas fa-hashtag"></i> Usage Limit
                                        </label>
                                        <input type="number" id="usage_limit_<?= $discount['discount_id'] ?>" 
                                               name="usage_limit" class="form-control" min=""
                                               value="<?= $discount['usage_limit'] ?>">
                                    </div>
                                </div>
                                
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="usage_per_user_<?= $discount['discount_id'] ?>" class="form-label">
                                            <i class="fas fa-user"></i> Usage Per User
                                        </label>
                                        <input type="number" id="usage_per_user_<?= $discount['discount_id'] ?>" 
                                               name="usage_per_user" class="form-control" min=""
                                               value="<?= $discount['usage_per_user'] ?>">
                                    </div>
                                </div>
                                
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="role_id_<?= $discount['discount_id'] ?>" class="form-label">
                                            <i class="fas fa-users"></i> Role Restriction
                                        </label>
                                        <select id="role_id_<?= $discount['discount_id'] ?>" name="role_id" class="form-select">
                                        <?= getRoleOptions($connection, $discount['role_id']) ?>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="Ddescription_<?= $discount['discount_id'] ?>" class="form-label">
                                    <i class="fas fa-file-alt"></i> Description
                                </label>
                                <textarea id="Ddescription_<?= $discount['discount_id'] ?>" name="Ddescription" 
                                          class="form-control" rows="3"><?= htmlspecialchars($discount['Ddescription']) ?></textarea>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                <i class="fas fa-times"></i> Cancel
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Save Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
        </tbody>
    </table>
    </div>
</div></div>

<script>
function toggleDiscountType(select) {
    const percentageInput = document.getElementById('percentage_input');
    const fixedInput = document.getElementById('fixed_input');
    
    if (select.value === 'percentage') {
        percentageInput.style.display = 'block';
        fixedInput.style.display = 'none';
        percentageInput.querySelector('input').required = true;
        fixedInput.querySelector('input').required = false;
    } else if (select.value === 'fixed') {
        percentageInput.style.display = 'none';
        fixedInput.style.display = 'block';
        percentageInput.querySelector('input').required = false;
        fixedInput.querySelector('input').required = true;
    } else {
        percentageInput.style.display = 'none';
        fixedInput.style.display = 'none';
        percentageInput.querySelector('input').required = false;
        fixedInput.querySelector('input').required = false;
    }
}

function toggleEditDiscountType(select, discountId) {
    const percentageInput = document.getElementById('edit_percentage_input_' + discountId);
    const fixedInput = document.getElementById('edit_fixed_input_' + discountId);
    
    if (select.value === 'percentage') {
        percentageInput.style.display = 'block';
        fixedInput.style.display = 'none';
    } else if (select.value === 'fixed') {
        percentageInput.style.display = 'none';
        fixedInput.style.display = 'block';
    }
}
</script>

<style>
.status-badge {
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: bold;
    text-transform: uppercase;
}

.status-badge.active {
    background-color: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.status-badge.inactive {
    background-color: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

.input-label {
    display: block;
    font-size: 12px;
    color: #666;
    margin-bottom: 4px;
}

.modal-title i {
    color: #0d6efd;
}

.form-label i {
    color: #6c757d;
    margin-right: 5px;
}
</style>