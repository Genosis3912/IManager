<div class="main-content" id="main-content">
    <h2>Add Supplier</h2>

    <form method="post" class="form-container">
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" required>

        <label for="contact">Contact:</label>
        <input type="text" id="contact" name="contact">

        <label for="email">Email:</label>
        <input type="email" id="email" name="email">

        <label for="address">Address:</label>
        <textarea id="address" name="address" rows="4"></textarea>

        <button type="submit" class="btn">Add Supplier</button>
    </form>

    <a href="<?=base_url('suppliers')?>" class="back-link">← Back to List</a>
</div>

<style>
.main-content h2 {
    color: #333;
    margin-bottom: 20px;
}

.form-container {
    background: #fff;
    padding: 20px;
    border-radius: 8px;
    max-width: 500px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.form-container label {
    font-weight: 500;
    margin-bottom: 5px;
}

.form-container input,
.form-container textarea {
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 1rem;
    transition: border-color 0.3s;
}

.form-container input:focus,
.form-container textarea:focus {
    border-color: #007bff;
    outline: none;
}

.btn {
    background: #007bff;
    color: #fff;
    padding: 10px 16px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 1rem;
    transition: 0.3s;
}

.btn:hover {
    background: #0056b3;
}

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
