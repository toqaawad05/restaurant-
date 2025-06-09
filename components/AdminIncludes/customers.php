<div id="customers" style="display: none;" class="section">
    <h4 class="section-title">Customers (<?= $total_customers ?>)</h4>

    <div class="box">
        <div class="table-wrapper">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Address</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $Customeres = mysqli_query($connection, "SELECT * from view_customers");
                    while ($Customers = mysqli_fetch_assoc($Customeres)) { 
                    ?>
                    <tr id="customer-<?= $Customers['customer_id'] ?>">
                        <td><?= $Customers['customer_id'] ?></td>
                        <td><?= htmlspecialchars($Customers['first_name']) . ' ' . htmlspecialchars($Customers['last_name']) ?></td>
                        <td><?= htmlspecialchars($Customers['email']) ?></td>
                        <td><?= htmlspecialchars($Customers['phone']) ?></td>
                        <td><?= htmlspecialchars($Customers['full_address']) ?></td>
                        <td><?= htmlspecialchars($Customers['created_at']) ?></td>
                        <td class="actions">
                            
                            <button class="btn btn-edit btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editcustomerModal<?= $Customers['customer_id'] ?>">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <a href="?delete_customer=<?= $Customers['customer_id'] ?>" 
                               onclick="return confirm('Are you sure you want to delete this customer?')" 
                               class="btn-delete">
                                <i class="fas fa-trash"></i> Delete
                            </a>
                        </td>
                    </tr>

                    <!-- Edit Customer Modal -->
                    <div class="modal fade" id="editcustomerModal<?= $Customers['customer_id'] ?>" tabindex="-1" aria-labelledby="editcustomerModalLabel<?= $Customers['customer_id'] ?>" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editcustomerModalLabel<?= $Customers['customer_id'] ?>">
                            Edit Customer #<?= $Customers['customer_id'] ?>
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        
                        <form method="POST" action="controllers/AdminControllers/edit_customer.php">
                            <input type="hidden" name="customer_id" value="<?= $Customers['customer_id'] ?>">
                            
                            <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="edit_first_name<?= $Customers['customer_id'] ?>" class="form-label">First Name</label>
                                    <input type="text" 
                                        id="edit_first_name<?= $Customers['customer_id'] ?>" 
                                        name="first_name" 
                                        class="form-control" 
                                        value="<?= htmlspecialchars($Customers['first_name']) ?>" 
                                        required>
                                </div>
                                </div>
                                
                                <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="edit_last_name<?= $Customers['customer_id'] ?>" class="form-label">Last Name</label>
                                    <input type="text" 
                                        id="edit_last_name<?= $Customers['customer_id'] ?>" 
                                        name="last_name" 
                                        class="form-control" 
                                        value="<?= htmlspecialchars($Customers['last_name']) ?>" 
                                        required>
                                </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="edit_email<?= $Customers['customer_id'] ?>" class="form-label">Email</label>
                                    <input type="email" 
                                        id="edit_email<?= $Customers['customer_id'] ?>" 
                                        name="email" 
                                        class="form-control" 
                                        value="<?= htmlspecialchars($Customers['email']) ?>" 
                                        required>
                                </div>
                                </div>
                                
                                <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="edit_phone<?= $Customers['customer_id'] ?>" class="form-label">Phone</label>
                                    <input type="tel" 
                                        id="edit_phone<?= $Customers['customer_id'] ?>" 
                                        name="phone" 
                                        class="form-control" 
                                        value="<?= htmlspecialchars($Customers['phone']) ?>" 
                                        placeholder="Enter phone number">
                                </div>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="edit_address<?= $Customers['customer_id'] ?>" class="form-label">Address</label>
                                <textarea id="edit_address<?= $Customers['customer_id'] ?>" 
                                        name="Caddress" 
                                        class="form-control" 
                                        rows="3" 
                                        placeholder="Enter full address"><?= htmlspecialchars($Customers['full_address']) ?></textarea>
                            </div>
                            </div>
                            
                            <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Save Changes
                            </button>
                            </div>
                        </form>
                        </div>
                    </div>
                    </div>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
