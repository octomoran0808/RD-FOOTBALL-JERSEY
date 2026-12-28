document.addEventListener('DOMContentLoaded', () => {
    if (window.lucide) {
        window.lucide.createIcons();
    }

    // Mobile navbar toggle
    const mobileMenuBtn = document.getElementById('mobile-menu-toggle');
    const mobileMenu = document.getElementById('mobile-menu');
    if (mobileMenuBtn && mobileMenu) {
        mobileMenuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    }

    // Admin sidebar mobile toggle
    const adminSidebarBtn = document.getElementById('admin-sidebar-toggle');
    const adminSidebar = document.getElementById('admin-sidebar');
    const adminBackdrop = document.getElementById('admin-sidebar-backdrop');
    if (adminSidebarBtn && adminSidebar && adminBackdrop) {
        const toggleSidebar = () => {
            adminSidebar.classList.toggle('-translate-x-full');
            adminBackdrop.classList.toggle('hidden');
        };
        adminSidebarBtn.addEventListener('click', toggleSidebar);
        adminBackdrop.addEventListener('click', toggleSidebar);
    }

    // Global delete confirmation modal
    const modal = document.getElementById('confirm-modal');
    const modalMessage = document.getElementById('confirm-modal-message');
    const modalForm = document.getElementById('confirm-modal-form');
    const modalMethod = document.getElementById('confirm-modal-method');
    const modalCancel = document.getElementById('confirm-modal-cancel');

    if (modal && modalForm) {
        document.querySelectorAll('[data-confirm-action]').forEach((btn) => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                modalForm.action = btn.getAttribute('data-confirm-action');
                if (modalMethod) {
                    modalMethod.value = btn.getAttribute('data-confirm-method') || 'DELETE';
                }
                if (modalMessage) {
                    modalMessage.textContent = btn.getAttribute('data-confirm-message') || 'Apakah Anda yakin ingin menghapus data ini?';
                }
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            });
        });

        const closeModal = () => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        };

        if (modalCancel) {
            modalCancel.addEventListener('click', closeModal);
        }
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                closeModal();
            }
        });
    }

    // Auto-dismiss flash alerts after 6 seconds
    document.querySelectorAll('[data-auto-dismiss]').forEach((alert) => {
        setTimeout(() => {
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 300);
        }, 6000);
    });
});
