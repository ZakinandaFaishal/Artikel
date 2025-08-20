document.addEventListener('DOMContentLoaded', function () {
    // --- Sidebar Toggle ---
    const sidebar = document.getElementById("sidebar");
    const toggleBtn = document.getElementById("sidebar-toggle");

    if (toggleBtn && sidebar) {
        toggleBtn.addEventListener("click", () => {
            sidebar.classList.toggle("-translate-x-full");
        });
    }

    // --- Dropdown Sidebar Artikel ---
    const artikelToggle = document.getElementById('artikel-toggle');
    const artikelSubmenu = document.getElementById('artikel-submenu');
    const artikelArrow = document.getElementById('artikel-arrow');

    if (artikelToggle && artikelSubmenu && artikelArrow) {
        artikelToggle.addEventListener('click', () => {
            artikelSubmenu.classList.toggle('hidden');
            // Pilih salah satu gaya animasi panah
            // artikelArrow.classList.toggle('fa-chevron-right');
            // artikelArrow.classList.toggle('fa-chevron-down');
            artikelArrow.classList.toggle('rotate-90'); // versi rotate
        });
    }

    // --- Menu Mobile ---
    const mobileMenuButton = document.getElementById('mobile-menu-button');
    const mobileMenu = document.getElementById('mobile-menu');

    if (mobileMenuButton && mobileMenu) {
        mobileMenuButton.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    }

    // --- Dropdown Artikel (versi navbar atas) ---
    const dropdownButton = document.getElementById('artikel-dropdown-button');
    const dropdownMenu = document.getElementById('artikel-dropdown-menu');
    const dropdownContainer = document.getElementById('artikel-dropdown-container');

    if (dropdownButton && dropdownMenu) {
        dropdownButton.addEventListener('click', () => {
            dropdownMenu.classList.toggle('hidden');
        });
    }

    // Tutup dropdown jika klik di luar
    document.addEventListener('click', (event) => {
        if (dropdownContainer && dropdownMenu && !dropdownContainer.contains(event.target)) {
            dropdownMenu.classList.add('hidden');
        }
    });

    // --- Modal Login ---
    const loginButton = document.getElementById('login-button');
    const loginModal = document.getElementById('login-modal');
    const closeModalButton = document.getElementById('close-modal-button');
    
    const openModal = () => loginModal && loginModal.classList.remove('hidden');
    const closeModal = () => loginModal && loginModal.classList.add('hidden');

    if (loginButton) loginButton.addEventListener('click', openModal);
    if (closeModalButton) closeModalButton.addEventListener('click', closeModal);
    
    if (loginModal) {
        loginModal.addEventListener('click', (event) => {
            if (event.target === loginModal) {
                closeModal();
            }
        });
    }

    // --- Dropdown Profil Pengguna (Baru) ---
    const profileDropdownButton = document.getElementById('profile-dropdown-button');
    const profileDropdownMenu = document.getElementById('profile-dropdown-menu');
    const profileDropdownContainer = document.getElementById('profile-dropdown-container');

    if (profileDropdownButton) {
        profileDropdownButton.addEventListener('click', () => {
            profileDropdownMenu.classList.toggle('hidden');
        });
    }

    // Tutup dropdown jika klik di luar area dropdown
    document.addEventListener('click', (event) => {
        if (profileDropdownContainer && !profileDropdownContainer.contains(event.target)) {
            if (profileDropdownMenu && !profileDropdownMenu.classList.contains('hidden')) {
                profileDropdownMenu.classList.add('hidden');
            }
        }
    });
});


