<?php // App/Views/Products/add.php ?>

<!-- Page Header -->
<div class="row align-items-center mb-4">
    <div class="col">
        <h4 class="fw-bold mb-1"><i class="bi bi-plus-circle me-2"></i>Add Product</h4>
        <small class="text-muted">Add a new product to inventory</small>
    </div>
    <div class="col-auto">
        <a href="<?= BASE_URL ?>Products/index" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> <span class="d-none d-sm-inline">Back</span>
        </a>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-12 col-xl-10">
        <div class="card shadow-sm border-0">
            <div class="card-body p-3 p-md-4">

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-circle-fill me-2"></i>
                        <strong>Error!</strong> <?= htmlspecialchars($error) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?= BASE_URL ?>Products/add" enctype="multipart/form-data">
                    <input type="hidden" name="_csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                    
                    <!-- Product Image Upload -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-image me-1"></i>Product Image
                        </label>
                        <div class="row g-3">
                            <div class="col-auto">
                                <!-- Preview Box -->
                                <div class="border rounded d-flex align-items-center justify-content-center bg-light position-relative"
                                     style="width: 140px; height: 140px;">
                                    <img id="imagePreview"
                                        src="#"
                                        alt="Preview"
                                        class="rounded d-none"
                                        style="width: 140px; height: 140px; object-fit: cover;">
                                    <i id="imagePlaceholder" class="bi bi-image fs-1 text-muted"></i>
                                </div>
                            </div>
                            <div class="col">
                                <div class="d-flex flex-column gap-2 h-100 justify-content-center">
                                    <button type="button"
                                            class="btn btn-outline-primary"
                                            onclick="document.getElementById('product_image').click()">
                                        <i class="bi bi-upload me-1"></i> Choose Image
                                    </button>
                                    <button type="button"
                                            class="btn btn-outline-danger d-none"
                                            id="removeImageBtn"
                                            onclick="removeImage()">
                                        <i class="bi bi-trash me-1"></i> Remove
                                    </button>
                                    <small class="text-muted">
                                        <i class="bi bi-info-circle me-1"></i>
                                        Supported: JPG, PNG, WEBP (Max 2MB)
                                    </small>
                                </div>
                            </div>
                        </div>
                        <input type="file"
                               name="product_image"
                               id="product_image"
                               class="d-none"
                               accept="image/jpeg,image/png,image/webp"
                               onchange="previewImage(this)">
                    </div>

                    <hr class="my-4">

                    <!-- Product Name -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-box-seam me-1"></i>Product Name <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="product_name" class="form-control form-control-lg"
                               placeholder="Enter product name"
                               value="<?= htmlspecialchars($old['product_name'] ?? '') ?>"
                               required autofocus>
                    </div>

                    <!-- Category & Supplier -->
                    <div class="row g-3 mb-3">
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-tag-fill me-1"></i>Category <span class="text-danger">*</span>
                            </label>
                            <select name="category_id" class="form-select" required>
                                <option value="">-- Select Category --</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat->category_id ?>"
                                        <?= ($old['category_id'] ?? '') == $cat->category_id ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($cat->category_name) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-truck me-1"></i>Supplier <span class="text-danger">*</span>
                            </label>
                            <select name="supplier_id" class="form-select" required>
                                <option value="">-- Select Supplier --</option>
                                <?php foreach ($suppliers as $sup): ?>
                                    <option value="<?= $sup->supplier_id ?>"
                                        <?= ($old['supplier_id'] ?? '') == $sup->supplier_id ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($sup->supplier_name) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <!-- Price, Unit & Reorder Level -->
                    <div class="row g-3 mb-3">
                        <div class="col-12 col-md-4">
                            <label class="form-label fw-semibold">
                                <span class="">₱</span> Price <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">₱</span>
                                <input type="number" name="price" class="form-control"
                                       placeholder="0.00"
                                       value="<?= htmlspecialchars($old['price'] ?? '0') ?>"
                                       step="0.01" min="0" required>
                            </div>
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-rulers me-1"></i>Unit
                            </label>
                            <input type="text" name="unit" class="form-control"
                                   placeholder="e.g. pcs, kg, box"
                                   value="<?= htmlspecialchars($old['unit'] ?? 'pcs') ?>">
                            <div class="form-text small">Measurement unit</div>
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-exclamation-triangle me-1"></i>Reorder Level
                            </label>
                            <input type="number" name="reorder_level" class="form-control"
                                   placeholder="10"
                                   value="<?= htmlspecialchars($old['reorder_level'] ?? '10') ?>"
                                   min="0">
                            <div class="form-text small">Low stock alert threshold</div>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-text-paragraph me-1"></i>Description
                        </label>
                        <textarea name="description" class="form-control" rows="4"
                                  placeholder="Enter product description (optional)"><?= htmlspecialchars($old['description'] ?? '') ?></textarea>
                    </div>

                    <hr class="my-4">

                    <!-- Action Buttons -->
                    <div class="d-flex flex-column flex-sm-row gap-2">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-save me-1"></i> Save Product
                        </button>
                        <a href="<?= BASE_URL ?>Products/index" class="btn btn-outline-secondary btn-lg">
                            <i class="bi bi-x-lg me-1"></i> Cancel
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<script>
function previewImage(input) {
    const preview     = document.getElementById('imagePreview');
    const placeholder = document.getElementById('imagePlaceholder');
    const removeBtn   = document.getElementById('removeImageBtn');

    if (input.files && input.files[0]) {
        const file = input.files[0];
        
        // Validate file size (2MB)
        if (file.size > 2 * 1024 * 1024) {
            alert('Image size must not exceed 2MB');
            input.value = '';
            return;
        }

        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.classList.remove('d-none');
            placeholder.classList.add('d-none');
            removeBtn.classList.remove('d-none');
        };
        reader.readAsDataURL(file);
    }
}

function removeImage() {
    const preview     = document.getElementById('imagePreview');
    const placeholder = document.getElementById('imagePlaceholder');
    const removeBtn   = document.getElementById('removeImageBtn');
    const input       = document.getElementById('product_image');

    preview.src = '#';
    preview.classList.add('d-none');
    placeholder.classList.remove('d-none');
    removeBtn.classList.add('d-none');
    input.value = '';
}
</script>
