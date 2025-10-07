<div class="main-content">
    <h2>Edit Category</h2>
    <form method="post" enctype="multipart/form-data" class="category-form">
        <div class="form-group">
            <label for="name">Category Name</label><br>
            <input type="text" id="name" name="name" value="<?= $category->name ?>" required>
        </div><br>

        <div class="form-group">
            <label for="description">Description</label><br>
            <textarea id="description" name="description" rows="4"><?= $category->description ?></textarea>
        </div><br>

        <div class="form-group">
            <label for="image">Category Image</label><br>
            <?php if($category->image): ?>
                <div class="preview">
                    <img src="<?= base_url($category->image) ?>" width="120" style="border-radius:5px; margin-bottom:10px;">
                </div>
            <?php endif; ?>
            <input type="file" id="image" name="image">
        </div><br>

        <button type="submit" class="btn-save">Update</button>
    </form>
</div>

<style>
    .main-content {
        padding: 20px;
        margin: 20px auto;
        max-width: 600px;
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .main-content h2 {
        margin-bottom: 15px;
        color: #333;
    }
    .form-group label {
        font-weight: 600;
        color: #444;
    }
    input[type="text"], 
    textarea, 
    input[type="file"] {
        width: 80%;
        padding: 8px;
        margin-top: 5px;
        border-radius: 5px;
        border: 1px solid #ccc;
    }
    .btn-save {
        padding: 10px 20px;
        background: #28a745;
        border: none;
        color: #fff;
        border-radius: 5px;
        cursor: pointer;
    }
    .btn-save:hover {
        background: #1e7e34;
    }
</style>
