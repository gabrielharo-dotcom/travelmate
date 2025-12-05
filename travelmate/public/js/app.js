// Estado de la aplicación
const AppState = {
    currentUser: null,
    currentInterface: null,
    isAdmin: false
};

// Inicialización
document.addEventListener('DOMContentLoaded', function () {
    initializeSidebarToggle();
});

// Inicializar toggle de sidebar
function initializeSidebarToggle() {
    // Sidebar toggle para cliente
    const clientToggle = document.getElementById('clientSidebarToggle');
    if (clientToggle) {
        clientToggle.addEventListener('click', () => toggleSidebar('client'));
    }

    // Sidebar toggle para admin
    const adminToggle = document.getElementById('adminSidebarToggle');
    if (adminToggle) {
        adminToggle.addEventListener('click', () => toggleSidebar('admin'));
    }

    // Inicializar sidebar según el tamaño de pantalla
    if (window.innerWidth > 768) {
        const clientSidebar = document.getElementById('clientSidebar');
        const adminSidebar = document.getElementById('adminSidebar');

        if (clientSidebar) {
            clientSidebar.classList.add('show');
            const mainContent = document.getElementById('clientMainContent');
            if (mainContent) mainContent.classList.add('with-sidebar');
        }

        if (adminSidebar) {
            adminSidebar.classList.add('show');
            const mainContent = document.getElementById('adminMainContent');
            if (mainContent) mainContent.classList.add('with-sidebar');
        }
    }
}

// Toggle sidebar
function toggleSidebar(type) {
    const sidebar = document.getElementById(type + 'Sidebar');
    const mainContent = document.getElementById(type + 'MainContent');

    if (sidebar) sidebar.classList.toggle('show');
    if (mainContent) mainContent.classList.toggle('with-sidebar');
}

// Manejar responsive
window.addEventListener('resize', function () {
    if (window.innerWidth > 768) {
        const clientSidebar = document.getElementById('clientSidebar');
        const adminSidebar = document.getElementById('adminSidebar');

        if (clientSidebar && !clientSidebar.classList.contains('show')) {
            clientSidebar.classList.add('show');
            const mainContent = document.getElementById('clientMainContent');
            if (mainContent) mainContent.classList.add('with-sidebar');
        }

        if (adminSidebar && !adminSidebar.classList.contains('show')) {
            adminSidebar.classList.add('show');
            const mainContent = document.getElementById('adminMainContent');
            if (mainContent) mainContent.classList.add('with-sidebar');
        }
    }
});
