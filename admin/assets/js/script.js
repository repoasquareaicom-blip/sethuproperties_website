document.addEventListener('DOMContentLoaded', function() {
    const menuToggle = document.getElementById('menu-toggle');
    const sidebar = document.getElementById('sidebar');
    const mainContent = document.querySelector('.main');

    // Toggle the sidebar when the hamburger icon is clicked
    if (menuToggle && sidebar) {
        menuToggle.addEventListener('click', function(event) {
            // This prevents the click from bubbling up to the main content and closing the sidebar immediately
            event.stopPropagation();
            sidebar.classList.toggle('active');
        });
    }

    // Close the sidebar when a click occurs on the main content area
    if (mainContent && sidebar) {
        mainContent.addEventListener('click', function() {
            // Check if the sidebar is open before trying to close it
            if (sidebar.classList.contains('active')) {
                sidebar.classList.remove('active');
            }
        });
    }
});