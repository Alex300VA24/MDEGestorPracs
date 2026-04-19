<script src="<?= BASE_URL ?>assets/js/sweetalert2/dist/sweetalert2.all.min.js"></script>
<script src="<?= BASE_URL ?>assets/js/errorHandler.js"></script>
<script src="<?= BASE_URL ?>assets/js/modalManager.js"></script>

<script>
window.addEventListener('unhandledrejection', event => {
    console.error('Promise rejection no manejada:', event.reason);
    const mensaje = event.reason?.message || String(event.reason);
    mostrarAlerta({ tipo: 'error', titulo: 'Error inesperado', mensaje: mensaje });
});

window.addEventListener('error', event => {
    console.error('Error global:', event.error);
    if (event.error?.message) {
        mostrarAlerta({ tipo: 'error', titulo: 'Error', mensaje: event.error.message });
    }
});
</script>

<!-- Sistema modular mejorado -->
<script src="<?= BASE_URL ?>assets/js/ModuleLoader.js"></script>
<script src="<?= BASE_URL ?>assets/js/ModuleManager.js"></script>
<script src="<?= BASE_URL ?>assets/js/api.js"></script>
<script src="<?= BASE_URL ?>assets/js/dashboard.js"></script>

<!-- Módulos de la aplicación (se cargan bajo demanda) -->
<script src="<?= BASE_URL ?>assets/js/inicio.js"></script>
<script src="<?= BASE_URL ?>assets/js/practicantes.js"></script>
<script src="<?= BASE_URL ?>assets/js/documentos.js"></script>
<script src="<?= BASE_URL ?>assets/js/asistencias.js"></script>
<script src="<?= BASE_URL ?>assets/js/reportes.js"></script>
<script src="<?= BASE_URL ?>assets/js/certificados.js"></script>
<script src="<?= BASE_URL ?>assets/js/usuariosTemplates.js"></script>
<script src="<?= BASE_URL ?>assets/js/usuarios.js"></script>

<script>
// Sidebar toggle functionality con animación fluida
const sidebar = document.getElementById('sidebar');
const mainContent = document.getElementById('main-content');
let expandTimeout;

if (sidebar && mainContent) {
    const isMobile = window.innerWidth < 768;
    
    if (!isMobile) {
        sidebar.addEventListener('mouseenter', () => {
            clearTimeout(expandTimeout);
            sidebar.classList.add('expanded');
            mainContent.classList.add('expanded');
        });

        sidebar.addEventListener('mouseleave', () => {
            expandTimeout = setTimeout(() => {
                sidebar.classList.remove('expanded');
                mainContent.classList.remove('expanded');
            }, 200);
        });
    } else {
        sidebar.classList.add('collapsed');
        mainContent.style.marginLeft = '0';
        mainContent.style.paddingLeft = '70px';
    }
    
    window.addEventListener('resize', () => {
        const isMobileNow = window.innerWidth < 768;
        if (isMobileNow) {
            sidebar.classList.remove('expanded');
            mainContent.classList.remove('expanded');
            mainContent.style.marginLeft = '0';
            mainContent.style.paddingLeft = '70px';
        } else {
            mainContent.style.paddingLeft = '0';
            if (!sidebar.classList.contains('expanded')) {
                mainContent.style.marginLeft = '';
            }
        }
    });
}

// Global modal close handlers
document.addEventListener('click', (e) => {
    // Close modal when clicking on modal-close button
    if (e.target.classList.contains('modal-close') || e.target.closest('.modal-close')) {
        const modal = e.target.closest('.modal-overlay');
        if (modal) {
            modal.classList.add('hidden');
            modal.removeAttribute('style');
        }
    }
    
    // Close modal when clicking outside modal-content
    if (e.target.classList.contains('modal-overlay')) {
        e.target.classList.add('hidden');
        e.target.removeAttribute('style');
    }
});

// Close modal with ESC key
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
        const modals = document.querySelectorAll('.modal-overlay:not(.hidden)');
        modals.forEach(modal => {
            modal.classList.add('hidden');
            modal.removeAttribute('style');
        });
    }
});

// Entrance animations for cards and activities
document.addEventListener('DOMContentLoaded', () => {
    setTimeout(() => {
        const cards = document.querySelectorAll('.stat-card');
        const activities = document.querySelectorAll('.activity-item');
        
        cards.forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            setTimeout(() => {
                card.style.transition = 'all 0.5s cubic-bezier(0.4, 0, 0.2, 1)';
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, index * 100);
        });

        activities.forEach((item, index) => {
            item.style.opacity = '0';
            item.style.transform = 'translateX(-20px)';
            setTimeout(() => {
                item.style.transition = 'all 0.4s cubic-bezier(0.4, 0, 0.2, 1)';
                item.style.opacity = '1';
                item.style.transform = 'translateX(0)';
            }, 400 + (index * 100));
        });
    }, 100);
});
</script>

</body>
</html>
