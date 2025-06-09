<?php
// Helper function to generate category options
function getCategoryOptions($connection, $selectedId = 0)
{
    $html = '';
    $result = mysqli_query($connection, "SELECT * FROM view_category");
    while ($cat = mysqli_fetch_assoc($result)) {
        $selected = ($cat['category_id'] == $selectedId) ? 'selected' : '';
        $html .= "<option value='{$cat['category_id']}' $selected>{$cat['Caname']}</option>";
    }
    return $html;
}

// Product data handling
$products = mysqli_query($connection, "
    SELECT * FROM view_products
");
?>

<div id="products" style="display: none;" class="section">
    <div class="card">
        <h4 class="section-title">Add New Product</h4>

        <div class="card">
            <form action="controllers/AdminControllers/add_product.php" method="POST" enctype="multipart/form-data" class="form">
                <div class="form-row">
                    <div class="form-col">
                        <div class="input-group">
                            <input type="text" name="Pname" placeholder="Product Name" class="input" required>
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="input-group">
                            <input type="number" step="0.01" name="price" placeholder="Price" class="input" required>
                        </div>
                    </div>
                    <div class="form-col">
                        <select name="category_id" class="input" required>
                            <?= getCategoryOptions($connection) ?>
                        </select>
                    </div>
                </div>

                <div class="form-row mt-2">
                    <div class="form-col">
                        <textarea name="Pdescription" placeholder="Description" class="input"></textarea>
                    </div>
                </div>

                <div class="form-row mt-2">
                    <div class="form-col">
                        <input type="file" name="image" class="input" accept="image/*">
                    </div>
                </div>

                <div class="form-row mt-3">
                    <div class="form-col">
                        <button type="submit" class="custom-btn primary">Add Product</button>
                    </div>
                </div>
            </form>
        </div>

        <h4 class="section-subtitle mt-4">Products (<?= mysqli_num_rows($products) ?>)</h4>

        <div class="table-wrapper">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Product ID</th>
                        <th>Image</th>
                        <th>Product Name</th>
                        <th>Description</th>
                        <th>Price</th>
                        <th>Category</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $count = 1;
                    while ($product = mysqli_fetch_assoc($products)): ?>
                        <tr id="product-<?= $product['product_id'] ?>">
                            <td><?= $count++ ?></td>
                            <td><img src="<?= htmlspecialchars($product['image_url']) ?>" width="50"></td>
                            <td><?= htmlspecialchars($product['Pname']) ?></td>
                            <td><?= htmlspecialchars($product['Pdescription']) ?></td>
                            <td>$<?= number_format($product['price'], 2) ?></td>
                            <td><?= htmlspecialchars($product['category_name']) ?></td>
                            <td>
                                <button class="btn btn-edit btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editProductModal<?= $product['product_id'] ?>">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <a href="?delete_product=<?= $product['product_id'] ?>"
                                    onclick="return confirm('Are you sure?')"
                                    class="btn-delete">Delete</a>
                            </td>
                        </tr>

                        <!-- Modal -->
                        <!-- Edit Product Modal -->
                        <div class="modal fade" id="editProductModal<?= $product['product_id'] ?>" tabindex="-1" aria-labelledby="editProductModalLabel<?= $product['product_id'] ?>" aria-hidden="true">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="editProductModalLabel<?= $product['product_id'] ?>">
                                            <i class="fas fa-box"></i> Edit Product #<?= $product['product_id'] ?>
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>

                                    <form method="POST" action="controllers/AdminControllers/edit_product.php" enctype="multipart/form-data">
                                        <input type="hidden" name="product_id" value="<?= $product['product_id'] ?>">

                                        <div class="modal-body">
                                            <div class="row">
                                                <!-- Product Name -->
                                                <div class="col-md-8">
                                                    <div class="mb-3">
                                                        <label for="Pname<?= $product['product_id'] ?>" class="form-label">
                                                            <i class="fas fa-tag"></i> Product Name
                                                        </label>
                                                        <input type="text"
                                                            id="Pname<?= $product['product_id'] ?>"
                                                            name="Pname"
                                                            class="form-control"
                                                            value="<?= htmlspecialchars($product['Pname']) ?>"
                                                            required
                                                            placeholder="Enter product name">
                                                    </div>
                                                </div>

                                                <!-- Price -->
                                                <div class="col-md-4">
                                                    <div class="mb-3">
                                                        <label for="price<?= $product['product_id'] ?>" class="form-label">
                                                            <i class="fas fa-dollar-sign"></i> Price
                                                        </label>
                                                        <div class="input-group">
                                                            <span class="input-group-text">$</span>
                                                            <input type="number"
                                                                id="price<?= $product['product_id'] ?>"
                                                                step="0.01"
                                                                name="price"
                                                                class="form-control"
                                                                value="<?= $product['price'] ?>"
                                                                required
                                                                min="0"
                                                                placeholder="0.00">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Category -->
                                            <div class="mb-3">
                                                <label for="category_id<?= $product['product_id'] ?>" class="form-label">
                                                    <i class="fas fa-list"></i> Category
                                                </label>
                                                <select id="category_id<?= $product['product_id'] ?>"
                                                    name="category_id"
                                                    class="form-select"
                                                    required>
                                                    <?= getCategoryOptions($connection, $product['category_id']) ?>
                                                </select>
                                            </div>

                                            <!-- Description -->
                                            <div class="mb-3">
                                                <label for="Pdescription<?= $product['product_id'] ?>" class="form-label">
                                                    <i class="fas fa-align-left"></i> Description
                                                </label>
                                                <textarea id="Pdescription<?= $product['product_id'] ?>"
                                                    name="Pdescription"
                                                    class="form-control"
                                                    rows="4"
                                                    placeholder="Enter product description"><?= htmlspecialchars($product['Pdescription']) ?></textarea>
                                            </div>

                                            <!-- Image Upload -->
                                            <div class="mb-3">
                                                <label for="image<?= $product['product_id'] ?>" class="form-label">
                                                    <i class="fas fa-image"></i> Product Image
                                                </label>
                                                <input type="file"
                                                    id="image<?= $product['product_id'] ?>"
                                                    name="image"
                                                    class="form-control"
                                                    accept="image/*">

                                                <!-- Current Image Preview -->
                                                <?php if (!empty($product['image_url'])) { ?>
                                                    <div class="mt-2">
                                                        <small class="text-muted d-block mb-2">Current Image:</small>
                                                        <div class="current-image-preview">
                                                            <img src="<?= $product['image_url'] ?>"
                                                                alt="Current product image"
                                                                class="img-thumbnail"
                                                                style="max-width: 100px; max-height: 100px; object-fit: cover;">
                                                            <div class="mt-1">
                                                                <small class="text-muted">Leave empty to keep current image</small>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php } else { ?>
                                                    <div class="form-text">
                                                        <i class="fas fa-info-circle"></i> Select an image file (JPG, PNG, GIF)
                                                    </div>
                                                <?php } ?>
                                            </div>

                                            <!-- Product Summary Card -->
                                            <div class="card bg-light mt-4">
                                                <div class="card-body">
                                                    <h6 class="card-title text-muted mb-3">
                                                        <i class="fas fa-info-circle"></i> Product Summary
                                                    </h6>
                                                    <div class="row">
                                                        <div class="col-6">
                                                            <small class="text-muted">Current Name:</small><br>
                                                            <strong><?= htmlspecialchars($product['Pname']) ?></strong>
                                                        </div>
                                                        <div class="col-6">
                                                            <small class="text-muted">Current Price:</small><br>
                                                            <strong class="text-success">$<?= number_format($product['price'], 2) ?></strong>
                                                        </div>
                                                    </div>
                                                </div>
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
    </div>
</div>