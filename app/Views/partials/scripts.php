<script>
document.addEventListener('DOMContentLoaded', () => {

    if (window.lucide) {
        lucide.createIcons();
    }

    const sidebar = document.querySelector('.app-sidebar');
    const toggle = document.querySelector('.sidebar-toggle');

    if (sidebar && toggle) {

        const isAdmin = sidebar.id === 'adminSidebar';
        const storageKey = isAdmin ? 'adminSidebarCollapsed' : 'studentSidebarCollapsed';

        if (localStorage.getItem(storageKey) === 'true') {
            sidebar.classList.add('collapsed');
        }

        toggle.addEventListener('click', () => {

            sidebar.classList.toggle('collapsed');

            localStorage.setItem(
                storageKey,
                sidebar.classList.contains('collapsed')
            );

        });

    }

    const dropdownButtons = document.querySelectorAll('.sidebar-dropdown-btn');

    if (dropdownButtons.length) {
        dropdownButtons.forEach((button) => {
            button.addEventListener('click', () => {
                const dropdown = button.closest('.sidebar-dropdown');

                if (!dropdown) {
                    return;
                }

                // Auto-expand sidebar if it's collapsed when clicking a dropdown category
                if (sidebar && sidebar.classList.contains('collapsed')) {
                    sidebar.classList.remove('collapsed');
                    const isAdmin = sidebar.id === 'adminSidebar';
                    const storageKey = isAdmin ? 'adminSidebarCollapsed' : 'studentSidebarCollapsed';
                    localStorage.setItem(storageKey, 'false');
                }

                const isOpen = dropdown.classList.contains('open');

                document.querySelectorAll('.sidebar-dropdown.open').forEach((item) => {
                    item.classList.remove('open');
                    const trigger = item.querySelector('.sidebar-dropdown-btn');

                    if (trigger) {
                        trigger.setAttribute('aria-expanded', 'false');
                    }
                });

                if (!isOpen) {
                    dropdown.classList.add('open');
                    button.setAttribute('aria-expanded', 'true');
                }
            });
        });
    }

    const logoutButton = document.getElementById('logoutButton');
    const logoutModal = document.getElementById('logoutModal');
    const cancelLogout = document.getElementById('cancelLogout');

    if (logoutButton && logoutModal) {

        logoutButton.addEventListener('click', function(e) {

            e.preventDefault();

            logoutModal.classList.add('show');

        });

        cancelLogout.addEventListener('click', function() {

            logoutModal.classList.remove('show');

        });

        logoutModal.addEventListener('click', function(e) {

            if (e.target === logoutModal) {
                logoutModal.classList.remove('show');
            }

        });

    }

});
</script>