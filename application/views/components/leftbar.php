<div class="sidebar" id="sidebar">
    <a href="<?=base_url('dashboard')?>">Dashboard</a>

    <div class="dropdown">
        <div class="dropdown-btn">Manage Products <span class="arrow">&#9662;</span></div>
        <div class="dropdown-container">
            <a href="<?=base_url('products/add')?>">Add Product</a>
            <a href="<?=base_url('products')?>">View Products</a>
        </div>
    </div>

    <div class="dropdown">
        <div class="dropdown-btn">Manage Suppliers <span class="arrow">&#9662;</span></div>
        <div class="dropdown-container">
            <a href="<?=base_url('suppliers/add')?>">Add Supplier</a>
            <a href="<?=base_url('suppliers')?>">View Suppliers</a>
        </div>
    </div>

    <div class="dropdown">
        <div class="dropdown-btn">Manage Invoices <span class="arrow">&#9662;</span></div>
        <div class="dropdown-container">
            <a href="<?=base_url('invoices/create')?>">Create Invoice</a>
            <a href="<?=base_url('invoices')?>">View Invoices</a>
        </div>
    </div>
    <?php if($this->session->userdata('role') == 'admin'): ?>
    <div class="dropdown">
        <div class="dropdown-btn">Manage Users <span class="arrow">&#9662;</span></div>
        <div class="dropdown-container">
            <a href="<?= base_url('admin/users') ?>">View Users</a>
            <a href="<?= base_url('admin/add_user') ?>">Add User</a>
        </div>
    </div>
    <div class="dropdown">
        <div class="dropdown-btn">Manage Categories <span class="arrow">&#9662;</span></div>
        <div class="dropdown-container">
            <a href="<?= base_url('categories') ?>">View Categories</a>
            <a href="<?= base_url('categories/add') ?>">Add Category</a>
        </div>
    </div>
<?php endif; ?>

</div>