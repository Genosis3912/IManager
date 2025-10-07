<div class="main-content" id="main-content">
    <h2>Invoice Items</h2>

    <?php if(!empty($items)): ?>
    <table class="invoice-table">
        <thead>
            <tr>
                <th>Product</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <?php $grand = 0; foreach($items as $item): 
                $total = $item->quantity * $item->price; 
                $grand += $total;
            ?>
            <tr>
                <td><?= $item->product_name ?></td>
                <td><?= $item->quantity ?></td>
                <td><?= number_format($item->price, 2) ?></td>
                <td><?= number_format($total, 2) ?></td>
            </tr>
            <?php endforeach; ?>
            <tr class="grand-total">
                <td colspan="3"><strong>Grand Total</strong></td>
                <td><strong><?= number_format($grand, 2) ?></strong></td>
            </tr>
        </tbody>
    </table>
    <?php else: ?>
    <p>No items found for this invoice.</p>
    <?php endif; ?>
</div>

<style>
.invoice-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    background: #fff;
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    border-radius: 8px;
    overflow: hidden;
}

.invoice-table th,
.invoice-table td {
    padding: 12px 15px;
    border: 1px solid #ddd;
    text-align: left;
}

.invoice-table th {
    background-color: #007bff;
    color: #fff;
    font-weight: 600;
}

.invoice-table tbody tr:nth-child(even) {
    background-color: #f9f9f9;
}

.invoice-table .grand-total td {
    background-color: #f0f2f5;
    font-weight: bold;
}
</style>
