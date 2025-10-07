<div class="main-content" id="main-content">

<h2>Edit Supplier</h2>
<form method="post">
    Name: <input type="text" name="name" value="<?= $supplier->name ?>" required><br>
    Contact: <input type="text" name="contact" value="<?= $supplier->contact ?>"><br>
    Email: <input type="email" name="email" value="<?= $supplier->email ?>"><br>
    Address: <textarea name="address"><?= $supplier->address ?></textarea><br>
    <button type="submit">Update Supplier</button>
</form>
<a href="<?=base_url('suppliers')?>">Back to List</a>
</div>