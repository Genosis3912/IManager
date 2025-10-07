<div class="main-content" id="main-content">
    <h2>Edit Product</h2>

    <form method="post" class="form-container">
        <label for="name">Name</label>
        <input type="text" id="name" name="name" value="<?= htmlspecialchars($product->name) ?>" required>

        <label for="sku">SKU</label>
        <input type="text" id="sku" name="sku" value="<?= htmlspecialchars($product->sku) ?>">

        <label for="supplier_id">Supplier</label>
        <select id="supplier_id" name="supplier_id" required>
            <option value="">Select Supplier</option>
            <?php foreach($suppliers as $s): ?>
                <option value="<?= $s->id ?>" <?= $product->supplier_id == $s->id ? 'selected' : '' ?>>
                    <?= htmlspecialchars($s->name) ?>
                </option>
            <?php endforeach; ?>
        </select>
         <label for="supplier_id">Category</label>
        <select id="category_id" name="category_id" required>
            <option value="">Select Category</option>
            <?php foreach($categories as $cat): ?>
                <option value="<?= $cat->id ?>" <?= isset($product) && $product->category_id == $cat->id ? 'selected' : '' ?>>
                    <?= $cat->name ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="price">Price</label>
        <input type="number" id="price" name="price" step="0.01" value="<?= $product->price ?>" required>

        <label for="stock">Stock</label>
        <input type="number" id="stock" name="stock" value="<?= $product->stock ?>" required>

        <button type="submit" class="btn">Update Product</button>
    </form>

    <a href="<?= base_url('products') ?>" class="back-link">← Back to List</a>
</div>

<style>
.main-content h2 {
    color: #333;
    margin-bottom: 20px;
}

/* Form container */
.form-container {
    background: #fff;
    padding: 25px;
    border-radius: 8px;
    max-width: 500px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    display: flex;
    flex-direction: column;
    gap: 15px;
}

/* Labels */
.form-container label {
    font-weight: 500;
    margin-bottom: 5px;
}

/* Inputs and select */
.form-container input,
.form-container select {
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 1rem;
    transition: border-color 0.3s;
}

.form-container input:focus,
.form-container select:focus {
    border-color: #007bff;
    outline: none;
}

/* Button */
.btn {
    background: #007bff;
    color: #fff;
    padding: 10px 16px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 1rem;
    transition: 0.3s;
}

.btn:hover {
    background: #0056b3;
}

/* Back link */
.back-link {
    display: inline-block;
    margin-top: 15px;
    text-decoration: none;
    color: #007bff;
}

.back-link:hover {
    text-decoration: underline;
}
</style>
