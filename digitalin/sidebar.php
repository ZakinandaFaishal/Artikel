<!-- Tombol Toggle (Muncul hanya di Mobile) -->
<button id="sidebar-toggle" class="md:hidden fixed top-4 left-4 z-50 p-2 bg-gray-800 text-white rounded-lg focus:outline-none">
    <i class="fas fa-bars"></i>
</button>

<!-- Sidebar -->
<aside id="sidebar" class="w-64 fixed inset-y-0 left-0 transform -translate-x-full md:translate-x-0 md:static flex-shrink-0 bg-gray-800 text-white flex flex-col transition-transform duration-300 ease-in-out z-40">
    <!-- Logo -->
    <div class="h-20 flex items-center justify-center bg-gray-900">
        <a href="index.php?page=home" class="flex items-center space-x-3">
            <img class="w-10 h-10" src="assets/images/logo.png" alt="Digitalin Logo">
            <span class="text-xl font-bold text-white">Digitalin</span>
        </a>
    </div>

    <!-- Menu Navigasi -->
    <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
        <a href="index.php?page=home" class="flex items-center px-4 py-2.5 rounded-lg hover:bg-gray-700">
            <i class="fas fa-home w-6 text-center"></i><span class="ml-4">Home</span>
        </a>

        <!-- Dropdown Artikel -->
        <div>
            <button id="artikel-toggle" class="w-full flex items-center justify-between px-4 py-2.5 rounded-lg hover:bg-gray-700">
                <span class="flex items-center"><i class="fas fa-newspaper w-6 text-center"></i><span class="ml-4">Artikel</span></span>
                <i id="artikel-arrow" class="fas fa-chevron-right transition-transform duration-300"></i>
            </button>
            <div id="artikel-submenu" class="hidden mt-2 ml-6 space-y-2">
                <a href="index.php?page=artikel&kategori=teknologi" class="block px-4 py-2 rounded-lg hover:bg-gray-700 text-sm">Konsep Teknologi</a>
                <a href="index.php?page=artikel&kategori=berita" class="block px-4 py-2 rounded-lg hover:bg-gray-700 text-sm">Berita IT</a>
                <a href="index.php?page=artikel&kategori=tips" class="block px-4 py-2 rounded-lg hover:bg-gray-700 text-sm">Tips & Trik</a>
            </div>
        </div>

        <a href="index.php?page=event" class="flex items-center px-4 py-2.5 rounded-lg hover:bg-gray-700">
            <i class="fas fa-calendar-alt w-6 text-center"></i><span class="ml-4">Event</span>
        </a>
        <a href="index.php?page=galeri" class="flex items-center px-4 py-2.5 rounded-lg hover:bg-gray-700">
            <i class="fas fa-images w-6 text-center"></i><span class="ml-4">Galeri</span>
        </a>
        <a href="index.php?page=klien" class="flex items-center px-4 py-2.5 rounded-lg hover:bg-gray-700">
            <i class="fas fa-handshake w-6 text-center"></i><span class="ml-4">Klien Kami</span>
        </a>
    </nav>
</aside>