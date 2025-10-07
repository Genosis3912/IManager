<div class="main-content" id="main-content">
    <h2 class="page-title">Categories</h2>
    <a href="<?= base_url('categories/add') ?>" class="btn-add">
         Add New Category</a>

    <div class="category-container">
        <?php foreach($categories as $c): ?>
            <a href="<?= base_url('categories/view_products_category/'.$c->id) ?>">
            <div class="card">
                <div class="card-image">
                    <?php if($c->image): ?>
                        <img src="<?= base_url($c->image) ?>" alt="<?= $c->name ?>">
                    <?php else: ?>
                        <div class="no-image">No Image</div>
                    <?php endif; ?>
                </div>
                <div class="card-info">
                    <h3><?= $c->name ?></h3>
                    <p><?= $c->description ?></p>
                    <!-- <div class="actions">
                        <a href="<?= base_url('categories/edit/'.$c->id) ?>" class="edit-btn">✏ Edit</a>
                        <a href="<?= base_url('categories/delete/'.$c->id) ?>" class="delete-btn" onclick="return confirm('Delete category?')">🗑 Delete</a>
                    </div> -->
                </div>
            </div></a>
        <?php endforeach; ?>
    </div>
</div>

<style>
.main-content {
    padding: 20px;
}
.page-title {
    margin-bottom: 15px;
    font-size: 22px;
    color: #333;
}
.btn-add {
    display: inline-block;
    margin-bottom: 25px;
    padding: 8px 15px;
    background: #007bff;
    color: #fff;
    border-radius: 5px;
    text-decoration: none;
    transition: background 0.3s;
}
.btn-add:hover { background: #0056b3; }

.category-container {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
}

.card {
    width: 220px;
    background: #fff;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 4px 8px rgba(0,0,0,0.08);
    cursor: pointer;
    display: flex;
    flex-direction: column;
    transition: transform 0.3s;
    position: relative;
}
.card:hover { transform: translateY(-5px); }

.card-image {
    width: 100%;
    height: 220px;
    overflow: hidden;
    transition: height 0.3s;
}
.card-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}
.no-image {
    width: 100%;
    height: 100%;
    background: #eaeaea;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #aaa;
    font-size: 14px;
}

.card-info {
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    background: #fff;
    padding: 10px;
    box-sizing: border-box;
    transform: translateY(100%);
    opacity: 0;
    transition: transform 0.3s, opacity 0.3s;
    display: flex;
    flex-direction: column;
    text-align: center;
}
.card:hover .card-info {
    background: #121212;
    transform: translateY(0);
    opacity: 1;
}

.card-info h3 {
    margin: 1px 0 1px;
    font-size: 18px;
    color: #d9ff00ff;
}
.card-info p {
    font-size: 13px;
    color: #ffffffff;
    margin-top: 1px;
    margin-bottom: 8px;
}
.actions a {
    padding: 5px 10px;
    border-radius: 5px;
    color: #ffffffff;
    text-decoration: none;
    margin: 0 4px 4px 0;
    font-size: 12px;
}
.edit-btn { background: #28a745; }
.delete-btn { background: #dc3545; }
.actions a:hover { opacity: 0.85; }

/* Responsive */
@media (max-width: 768px) { .card { width: 45%; } }
@media (max-width: 480px) { .card { width: 100%; } }
</style>
