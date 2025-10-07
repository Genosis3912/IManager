<div class="main-content" id="main-content">
    <h2><?= isset($user) ? 'Edit User' : 'Add User' ?></h2>

    <form method="post" class="form-container">
        <label for="name">Name</label>
        <input type="text" id="name" name="name" value="<?= htmlspecialchars($user->username ?? '') ?>" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($user->email ?? '') ?>" required>

        <label for="password">Password <?= isset($user) ? '(leave blank to keep current)' : '' ?></label>
        <input type="password" id="password" name="password" <?= isset($user) ? '' : 'required' ?>>

        <label for="role">Role</label>
        <select id="role" name="role" required>
            <option value="staff" <?= (isset($user) && $user->role=='staff') ? 'selected' : '' ?>>Staff</option>
            <option value="admin" <?= (isset($user) && $user->role=='admin') ? 'selected' : '' ?>>Admin</option>
        </select>

        <button type="submit" class="btn">Save User</button>
    </form>

    <a href="<?= base_url('admin') ?>" class="back-link">← Back to Users</a>
</div>

<style>
.main-content h2 {
    color: #333;
    margin-bottom: 20px;
}

/* Form container */
.form-container {
    background: #fff;
    padding: 25px;
    border-radius: 8px;
    max-width: 450px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    display: flex;
    flex-direction: column;
    gap: 15px;
}

/* Labels */
.form-container label {
    font-weight: 500;
    margin-bottom: 5px;
}

/* Inputs and select */
.form-container input,
.form-container select {
    padding: 10px;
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

/* Button */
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
