<div class="main-content" id="main-content">
    <h2>Create Invoice</h2>

    <form method="post" class="form-container">
        <!-- Customer Info -->
        <label for="customer_name">Customer Name:</label>
        <input type="text" id="customer_name" name="customer_name" required>

        <label for="customer_phone">Phone Number:</label>
        <input type="text" id="customer_phone" name="customer_phone">

        <label for="customer_email">Email:</label>
        <input type="email" id="customer_email" name="customer_email">

        <!-- Products Selection -->
        <label for="products">Select Products:</label>
        <select id="products" name="products[]" multiple required>
            <?php foreach($products as $p): ?>
                <option value="<?= $p->id ?>" data-stock="<?= $p->stock ?>" data-price="<?= $p->price ?>">
                    <?= $p->name ?> (Stock: <?= $p->stock ?>)
                </option>
            <?php endforeach; ?>
        </select>

        <div id="quantity-container"></div>

        <button type="submit" class="btn">Create Invoice</button>
    </form>

    <a href="<?=base_url('invoices')?>" class="back-link">← Back to List</a>
</div>

<!-- Include jQuery and Select2 for searchable multi-select -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {
    $('#products').select2({ placeholder: "Select products", width: '100%' });

    function updateQuantities() {
        const container = $('#quantity-container');
        container.empty();

        $('#products option:selected').each(function() {
            const productId = $(this).val();
            const productName = $(this).text();
            const stock = $(this).data('stock');
            const price = $(this).data('price');

            container.append(`
                <div class="quantity-input">
                    <h4>${productName}</h4>
                    <label>Unit Price:</label>
                    <input type="number" name="unit_price[${productId}]" value="${price}" min="0" step="0.01" readonly>
                    <label>Quantity:</label>
                    <input type="number" name="quantity[${productId}]" min="1" max="${stock}" value="1" required>
                    <label>Total Price:</label>
                    <input type="number" name="total_price[${productId}]" value="${price}" readonly>
                </div>
            `);
        });
    }

    // Calculate total price when unit price or quantity changes
    $('#quantity-container').on('input', 'input[name^="unit_price"], input[name^="quantity"]', function() {
        const parent = $(this).closest('.quantity-input');
        const unit = parseFloat(parent.find('input[name^="unit_price"]').val()) || 0;
        const qty = parseFloat(parent.find('input[name^="quantity"]').val()) || 0;
        parent.find('input[name^="total_price"]').val((unit * qty).toFixed(2));
    });

    $('#products').on('change', updateQuantities);
});
</script>

<style>
.form-container {
    background: #fff;
    padding: 20px;
    border-radius: 8px;
    max-width: 800px;
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.form-container label {
    font-weight: 500;
}

.form-container input[type="text"],
.form-container input[type="number"],
.form-container input[type="email"],
.form-container select {
    padding: 8px 12px;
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

.quantity-input {
    margin-top: 15px;
    background: #f8f9fa;
    padding: 12px;
    border-radius: 8px;
    display: grid;
    grid-template-columns: 1fr 1fr 1fr 1fr;
    gap: 10px;
    align-items: center;
}

.quantity-input h4 {
    grid-column: 1 / -1;
    margin: 0;
}

.btn {
    background: #007bff;
    color: #fff;
    padding: 10px 16px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 1rem;
}

.btn:hover { background: #0056b3; }

.back-link {
    display: inline-block;
    margin-top: 15px;
    text-decoration: none;
    color: #007bff;
}

.back-link:hover { text-decoration: underline; }
</style>
