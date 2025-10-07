<div class="main-content" id="main-content">
    <h2>Dashboard</h2>

    <!-- Analytics Cards -->
    <div class="dashboard-cards">
        <div class="card bg-primary">
            <div class="card-body">
                <div class="card-info">
                    <h5>Products</h5>
                    <p><?= $products_count ?? 0 ?></p>
                </div>
                <i class="fa fa-box fa-2x"></i>
            </div>
        </div>
        <div class="card bg-success">
            <div class="card-body">
                <div class="card-info">
                    <h5>Suppliers</h5>
                    <p><?= $suppliers_count ?? 0 ?></p>
                </div>
                <i class="fa fa-truck fa-2x"></i>
            </div>
        </div>
        <div class="card bg-warning text-dark">
            <div class="card-body">
                <div class="card-info">
                    <h5>Invoices</h5>
                    <p><?= $invoices_count ?? 0 ?></p>
                </div>
                <i class="fa fa-file-invoice-dollar fa-2x"></i>
            </div>
        </div>
        <div class="card bg-danger">
            <div class="card-body">
                <div class="card-info">
                    <h5>Low Stock</h5>
                    <p><?= $low_stock_count ?? 0 ?></p>
                </div>
                <i class="fa fa-exclamation-triangle fa-2x"></i>
            </div>
        </div>
    </div>

    <!-- Recent Products Table -->
    <div class="table-card">
        <h4>Recent Products</h4>
        <table class="styled-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Supplier</th>
                    <th>Price</th>
                    <th>Stock</th>
                </tr>
            </thead>
            <tbody>
                <?php if(!empty($recent_products)): ?>
                    <?php foreach($recent_products as $p): ?>
                    <tr>
                        <td><?= $p->id ?></td>
                        <td><?= $p->name ?></td>
                        <td><?= $p->supplier_name ?? 'N/A' ?></td>
                        <td><?= $p->price ?></td>
                        <td>
                            <?= $p->stock ?>
                            <?php if($p->stock < 10): ?>
                                <span class="badge bg-danger">Low</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="5" class="text-center">No products found</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Recent Invoices Table -->
    <div class="table-card">
        <h4>Recent Invoices</h4>
        <table class="styled-table">
            <thead>
                <tr>
                    <th>Invoice ID</th>
                    <th>Customer</th>
                    <th>Total Amount</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                
                <?php 
                // echo("<pre>");
                //     print_r($recent_invoices);
                //     exit();
                    if(!empty($recent_invoices)): ?>
                    <?php foreach($recent_invoices as $inv): ?>
                    <tr>
                        <td><?= $inv->id ?></td>
                        <td><?= $inv->customer_name ?></td>
                        <td><?= $inv->total ?></td>
                        <td><?= $inv->created_at ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="4" class="text-center">No invoices found</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Sales Chart -->
    <div class="table-card">
        <h4>Sales Analytics (Last 7 Days)</h4>
        <canvas id="salesChart" height="100"></canvas>
    </div>
</div>

<style>
.main-content h2 {
    margin-bottom: 20px;
}

/* Dashboard Cards */
.dashboard-cards {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 30px;
}

.dashboard-cards .card {
    background-color: #ffffff;
    flex: 1 1 200px;
    color: #c4bbbbff;
    padding: 20px;
    border-radius: 8px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
}

.dashboard-cards .card.text-dark { color: #000; }

.card-info h5 {
    margin: 0 0 5px 0;
}

.card-info p {
    margin: 0;
    font-size: 1.5rem;
    font-weight: 600;
}

/* Tables */
.table-card {
    background: #fff;
    padding: 20px;
    border-radius: 8px;
    margin-bottom: 30px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
}

.styled-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}

.styled-table th,
.styled-table td {
    padding: 12px 15px;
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

/* Badges */
.badge {
    padding: 2px 6px;
    border-radius: 4px;
    font-size: 0.75rem;
    font-weight: 500;
}

/* Chart */
#salesChart {
    width: 100%;
}
</style>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('salesChart').getContext('2d');
const salesChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?= json_encode($chart_labels ?? []) ?>,
        datasets: [{
            label: 'Sales Amount',
            data: <?= json_encode($chart_data ?? []) ?>,
            borderColor: 'rgba(54, 162, 235, 1)',
            backgroundColor: 'rgba(54, 162, 235, 0.2)',
            fill: true,
            tension: 0.3
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: true } },
        scales: { y: { beginAtZero: true } }
    }
});
</script>
