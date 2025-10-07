<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Panel</title>
<style>
body{
    margin: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* Header */
.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background-color: #007bff;
    color: #fff;
    padding: 12px 20px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    position: sticky;
    top: 0;
    z-index: 1000;
}

.header .logo {
    font-size: 1.5rem;
    font-weight: bold;
}

.header .nav {
    display: flex;
    align-items: center;
    gap: 15px;
}

.header .nav a {
    color: #fff;
    text-decoration: none;
    padding: 6px 12px;
    border-radius: 4px;
    transition: 0.3s;
    font-weight: 500;
}

.header .nav a:hover {
    background: rgba(255, 255, 255, 0.2);
}

.header .user-info {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 0.95rem;
}

/* Toggle button */
.toggle-btn {
    font-size: 1.5rem;
    cursor: pointer;
    margin-right: 10px;
}

/* Sidebar */
.sidebar {
    width: 250px;
    background-color: #2c3e50;
    min-height: 100vh;
    padding-top: 60px; /* header height */
    position: fixed;
    left: 0;
    top: 0;
    overflow-y: auto;
    transition: transform 0.3s ease;
}

.sidebar.hidden {
    transform: translateX(-100%);
}

.sidebar a, .dropdown-btn {
    display: block;
    color: #ecf0f1;
    padding: 12px 20px;
    text-decoration: none;
    font-weight: 500;
    transition: 0.3s;
}

.sidebar a:hover, .dropdown-btn:hover {
    background-color: #34495e;
}

/* Dropdown */
.dropdown-btn {
    cursor: pointer;
    position: relative;
}

.dropdown-btn .arrow {
    float: right;
    transition: transform 0.3s ease;
}

.dropdown-btn.active .arrow {
    transform: rotate(180deg);
}

.dropdown-container {
    display: none;
    background-color: #34495e;
    padding-left: 15px;
}

.dropdown-btn.active + .dropdown-container {
    display: block;
}

/* Main content */
.main-content {
    margin-left: 250px;
    padding: 20px;
    transition: margin-left 0.3s ease;
    min-height: calc(100vh - 120px); /* header + footer */
    background: #f0f2f5;
}

.main-content.full {
    margin-left: 0;
}

/* Footer */
.footer {
    background-color: #f8f9fa;
    padding: 15px 20px;
    text-align: center;
    font-size: 0.9rem;
    color: #555;
    border-top: 1px solid #ddd;
}
</style>
</head>
<body>

<!-- Header -->
<div class="header">
    <div class="logo">
        <span class="toggle-btn" onclick="toggleSidebar()">☰</span> My Inventory
    </div>
    <div class="nav">
        <div class="user-info">
            Hello, <?= $this->session->userdata('username') ?>
        </div>
        <a href="<?=base_url('auth/logout')?>">Logout</a>
    </div>
</div>