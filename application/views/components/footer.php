<div class="footer">
    &copy; <?= date('Y') ?> My Inventory System
</div>

<script>
// Sidebar toggle
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const content = document.getElementById('main-content');
    sidebar.classList.toggle('hidden');
    content.classList.toggle('full');
}

// Dropdown toggle
var dropdowns = document.getElementsByClassName("dropdown-btn");
for (var i = 0; i < dropdowns.length; i++) {
    dropdowns[i].addEventListener("click", function() {
        this.classList.toggle("active");
    });
}
</script>

</body>
</html>