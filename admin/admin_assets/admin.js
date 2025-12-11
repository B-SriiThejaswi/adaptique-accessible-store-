// Toggle sidebar on small screens if you later add a button
function toggleSidebar() {
    const sidebar = document.querySelector('.sidebar');
    if (!sidebar) return;
    sidebar.classList.toggle('open');
}

// Show measurements content in Bootstrap modal (used in view_orders.php)
function showMeasurements(orderId) {
    const hiddenDiv = document.getElementById('m-' + orderId);
    if (!hiddenDiv) return;

    const body = document.getElementById('measureBody');
    body.innerHTML = hiddenDiv.innerHTML;

    const modalElement = document.getElementById('measureModal');
    const modal = new bootstrap.Modal(modalElement);
    modal.show();
}
