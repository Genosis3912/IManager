<div class="main-content">
    <h2>Add Category</h2>
    <form method="post" enctype="multipart/form-data" class="category-form">
        <div class="form-group">
            <label for="name">Category Name</label><br>
            <input type="text" id="name" name="name" required>
        </div><br>

        <div class="form-group">
            <label for="description">Description</label><br>
            <textarea id="description" name="description" rows="4"></textarea>
        </div><br>

        <div class="form-group">
            <label for="image">Category Image</label><br>
            <input type="file" id="image" name="image">
        </div><br>

        <button type="submit" class="btn-save">Save</button>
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
        background: #007bff;
        border: none;
        color: #fff;
        border-radius: 5px;
        cursor: pointer;
    }
    .btn-save:hover {
        background: #0056b3;
    }
</style>
