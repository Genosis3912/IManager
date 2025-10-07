<div class="main-content" id="main-content">
    <h2>Invoices</h2>

  
    <a href="<?=base_url('invoices/create')?>" class="btn">Create Invoice</a>
  <!-- Search Bar -->
    <input type="text" id="invoiceSearch" placeholder="Search invoices..." style="padding: 8px; margin-bottom: 10px; border-radius: 5px; border: 1px solid #ccc;">

    <?php if(!empty($invoices)): ?>
    <table class="styled-table" id="invoiceTable">
        <thead>
            <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Total Amount</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($invoices as $inv): ?>
            <tr>
                <td><?= $inv->id ?></td>
                <td><?= $inv->customer_name ?></td>
                <td><?= number_format($inv->total_amount, 2) ?></td>
                <td>
                    <a href="<?=base_url('invoices/view/'.$inv->id)?>" class="action-link">View</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
    <p>No invoices found.</p>
    <?php endif; ?>

    <a href="<?=base_url('dashboard')?>" class="back-link">← Back to Dashboard</a>
</div>

<style>
/* Styled table */
.styled-table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
    box-shadow: 0 4px 8px rgba(0,0,0,0.05);
    border-radius: 8px;
    overflow: hidden;
    margin-top: 15px;
}

.styled-table th,
.styled-table td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

.styled-table th {
    background-color: #007bff;
    color: #fff;
    font-weight: 600;
}

.styled-table tr:nth-child(even) {
    background-color: #f8f9fa;
}

.styled-table tr:hover {
    background-color: #e6f0ff;
}

.action-link {
    color: #007bff;
    text-decoration: none;
}

.action-link:hover {
    text-decoration: underline;
}

/* Buttons */
.btn {
    display: inline-block;
    margin-bottom: 10px;
    background: #007bff;
    color: #fff;
    padding: 8px 16px;
    border-radius: 5px;
    text-decoration: none;
    font-weight: 500;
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

<script>
document.getElementById('invoiceSearch').addEventListener('keyup', function() {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll('#invoiceTable tbody tr');

    rows.forEach(row => {
        let id = row.cells[0].textContent.toLowerCase();
        let customer = row.cells[1].textContent.toLowerCase();
        let total = row.cells[2].textContent.toLowerCase();

        if(id.indexOf(filter) > -1 || customer.indexOf(filter) > -1 || total.indexOf(filter) > -1) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
});
</script>
