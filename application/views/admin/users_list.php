<div class="main-content" id="main-content">
    <h2>Manage Users</h2>
    <a href="<?= base_url('admin/add_user') ?>" class="btn">Add User</a>
   <!-- Search by Name -->
    <input type="text" id="userSearch" placeholder="Search by name..." style="padding: 8px; margin-bottom: 10px; border-radius: 5px; border: 1px solid #ccc;">

    <!-- Table container -->
    <div class="table-container">
        <table class="styled-table" id="usersTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($users as $u): ?>
                <tr>
                    <td><?= $u->id ?></td>
                    <td><?= htmlspecialchars($u->username) ?></td>
                    <td><?= htmlspecialchars($u->email) ?></td>
                    <td><?= htmlspecialchars($u->role) ?></td>
                    <td class="action-links">
                        <a href="<?= base_url('admin/edit_user/'.$u->id) ?>" class="edit" >Edit</a>
                        <a href="<?= base_url('admin/delete_user/'.$u->id) ?>" class="delete" onclick="return confirm('Delete user?')">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div id="pagination" style="margin-top: 15px; text-align: center;"></div>
</div>

<script>
const rowsPerPage = 10;
const table = document.getElementById('usersTable');
const tbody = table.querySelector('tbody');
const allRows = Array.from(tbody.querySelectorAll('tr'));
const paginationContainer = document.getElementById('pagination');
let filteredRows = allRows;
let currentPage = 1;

function displayPage(page, dataRows = null) {
    const data = dataRows || filteredRows;
    const start = (page - 1) * rowsPerPage;
    const end = start + rowsPerPage;

    // Hide all rows first
    allRows.forEach(row => row.style.display = 'none');

    // Show only the current page's rows
    data.forEach((row, index) => {
        if (index >= start && index < end) row.style.display = '';
    });

    renderPagination(page, data);
}

function renderPagination(page, dataRows = null) {
    const data = dataRows || filteredRows;
    const totalPages = Math.ceil(data.length / rowsPerPage);
    let html = '';

    if (totalPages <= 1) {
        paginationContainer.innerHTML = '';
        return;
    }

    if (page > 1) {
        html += `<button onclick="displayPage(${page - 1})">&laquo; Prev</button> `;
    }

    for (let i = 1; i <= totalPages; i++) {
        html += `<button onclick="displayPage(${i})" ${i === page ? 'style="font-weight:bold;"' : ''}>${i}</button> `;
    }

    if (page < totalPages) {
        html += `<button onclick="displayPage(${page + 1})">Next &raquo;</button>`;
    }

    paginationContainer.innerHTML = html;
}

// Search by Name
document.getElementById('userSearch').addEventListener('keyup', function() {
    const filter = this.value.toLowerCase();
    filteredRows = allRows.filter(row => row.cells[1].textContent.toLowerCase().includes(filter));
    displayPage(1, filteredRows); // always show page 1 after filtering
});

// Initialize
displayPage(currentPage);
</script>


<style>
#pagination button {
    margin: 0 3px;
    padding: 5px 10px;
    border-radius: 5px;
    border: 1px solid #007bff;
    background: #fff;
    color: #007bff;
    cursor: pointer;
    transition: 0.3s;
}

#pagination button:hover {
    background: #007bff;
    color: #fff;
}

.main-content h2 {
    color: #333;
    margin-bottom: 20px;
}

/* Button */
.btn {
    display: inline-block;
    margin-bottom: 15px;
    padding: 10px 16px;
    background: #007bff;
    color: #fff;
    border-radius: 5px;
    text-decoration: none;
    transition: 0.3s;
}

.btn:hover {
    background: #0056b3;
}

/* Table styling */
.table-container {
    overflow-x: auto;
}

.styled-table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}

.styled-table th, .styled-table td {
    padding: 12px 15px;
    text-align: left;
}

.styled-table thead {
    background-color: #007bff;
    color: #fff;
    font-weight: bold;
}

.styled-table tbody tr {
    border-bottom: 1px solid #ddd;
}

.styled-table tbody tr:nth-of-type(even) {
    background-color: #f9f9f9;
}

.styled-table tbody tr:hover {
    background-color: #f1f1f1;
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
</style>
