<div id="categories" style="display: none;" class="section mb-5">
  <div class="card">
    <h4 class="section-title mb-3">Add New Category</h4>
    
    <div class="card">
      <form method="POST" action="controllers/AdminControllers/add_category.php" class="form">
        <div class="form-row">
          <div class="form-col">
            <div class="input-group">
              <input type="text" name="Caname" placeholder="Category Name" class="input" required>
              <input type="text" name="Cicon" placeholder="Icon Class (e.g. fas fa-utensils)" class="input">
              <button type="submit" class="custom-btn primary">Add Category</button>
            </div>
          </div>
        </div>
      </form>
    </div>

    <h4 class="section-subtitle mt-4">Categories (<?= $total_categories ?>)</h4>
    
    <div class="table-wrapper">
      <table class="custom-table">
        <thead>
          <tr>
            <th>Category No.</th>
            <th>Icon</th>
            <th>Category Name</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php 
          $counter=1;
          $Categories_query = mysqli_query($connection, "SELECT * from Category");
          while ($Categories = mysqli_fetch_assoc($Categories_query)) { 
          ?>
          <tr id="category-<?= $Categories['category_id'] ?>">
            <td><?= $counter++ ?></td>
            <td><i class="<?= htmlspecialchars($Categories['Cicon']) ?>"></i></td>
            <td><?= htmlspecialchars($Categories['Caname']) ?></td>
            <td>
            <button class="btn btn-edit btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editCategoryModal<?= $Categories['category_id'] ?>">
                <i class="fas fa-edit"></i> Edit
            </button>
              <a href="?delete_Category=<?= $Categories['category_id'] ?>" onclick="return confirm('Are you sure?')" class="btn-delete">Delete</a>
            </td>
          </tr>

          <!-- Modal -->
          <!-- Edit Category Modal -->
          <div class="modal fade" id="editCategoryModal<?= $Categories['category_id'] ?>" tabindex="-1" aria-labelledby="editCategoryModalLabel<?= $Categories['category_id'] ?>" aria-hidden="true">
            <div class="modal-dialog">
              <div class="modal-content">
                <form method="POST" action="controllers/AdminControllers/edit_category.php">
                  <input type="hidden" name="category_id" value="<?= $Categories['category_id'] ?>">
                  
                  <div class="modal-header">
                    <h5 class="modal-title" id="editCategoryModalLabel<?= $Categories['category_id'] ?>">
                      Edit Category #<?= $Categories['category_id'] ?>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  
                  <div class="modal-body">
                    <div class="mb-3">
                      <label for="Caname<?= $Categories['category_id'] ?>" class="form-label">Category Name</label>
                      <input type="text" 
                            id="Caname<?= $Categories['category_id'] ?>" 
                            name="Caname" 
                            class="form-control" 
                            value="<?= htmlspecialchars($Categories['Caname']) ?>" 
                            required>
                    </div>
                    
                    <div class="mb-3">
                      <label for="Cicon<?= $Categories['category_id'] ?>" class="form-label">Icon Class</label>
                      <input type="text" 
                            id="Cicon<?= $Categories['category_id'] ?>" 
                            name="Cicon" 
                            class="form-control" 
                            value="<?= htmlspecialchars($Categories['Cicon']) ?>" 
                            placeholder="e.g., fas fa-home">
                    </div>
                  </div>
                  
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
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