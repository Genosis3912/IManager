
<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: #f0f2f5;
        margin: 0;
    }a

    h2 {
        color: #333;
        margin-bottom: 20px;
    }

    .btn {
        display: inline-block;
        padding: 8px 16px;
        background: #007bff;
        color: #fff;
        border-radius: 5px;
        text-decoration: none;
        margin-bottom: 15px;
        transition: 0.3s;
    }

    .btn:hover {
        background: #0056b3;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background: #fff;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    th, td {
        padding: 12px 15px;
        text-align: left;
    }

    th {
        background: #007bff;
        color: white;
        font-weight: 600;
    }

    tr:nth-child(even) {
        background: #f9f9f9;
    }

    tr:hover {
        background: #e1f0ff;
    }

    .action-links a {
        margin-right: 8px;
        padding: 5px 10px;
        border-radius: 5px;
        text-decoration: none;
        font-size: 0.9rem;
        transition: 0.3s;
    }

    .action-links a.edit {
        background: #28a745;
        color: white;
    }

    .action-links a.edit:hover {
        background: #1e7e34;
    }

    .action-links a.delete {
        background: #dc3545;
        color: white;
    }

    .action-links a.delete:hover {
        background: #a71d2a;
    }

    .back-link {
        display: inline-block;
        margin-top: 20px;
        text-decoration: none;
        color: #007bff;
    }

    .back-link:hover {
        text-decoration: underline;
    }
</style>
<div class="main-content" id="main-content">

<h2>Suppliers</h2>


<a href="<?=base_url('suppliers/add')?>" class="btn">Add Supplier</a>
<!-- Search Bar -->
<input type="text" id="supplierSearch" placeholder="Search suppliers..." style="padding: 8px; margin-bottom: 10px; border-radius: 5px; border: 1px solid #ccc;">

<table id="supplierTable">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Contact</th>
            <th>Email</th>
            <th>Address</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach($suppliers as $s): ?>
        
        <tr>
            
            <td><?= $s->id ?></td>
            <td><?= $s->name ?></td>
            <td><?= $s->contact ?></td>
            <td><?= $s->email ?></td>
            <td><?= $s->address ?></td>
            <td class="action-links">
                <a href="<?=base_url('suppliers/edit/'.$s->id)?>" class="edit">Edit</a> 
                <a href="<?=base_url('suppliers/delete/'.$s->id)?>" class="delete" onclick="return confirm('Delete?')">Delete</a>
                <a href="<?= base_url('suppliers/view_products_supplier/'.$s->id)?>" class="edit">View Products</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<a href="<?=base_url('dashboard')?>" class="back-link">Back to Dashboard</a>
</div>

<style>
/* Your existing styles remain unchanged */
</style>

<script>
document.getElementById('supplierSearch').addEventListener('keyup', function() {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll('#supplierTable tbody tr');

    rows.forEach(row => {
        let match = false;
        row.querySelectorAll('td').forEach(td => {
            if(td.textContent.toLowerCase().indexOf(filter) > -1){
                match = true;
            }
        });
        row.style.display = match ? '' : 'none';
    });
});
</script>
