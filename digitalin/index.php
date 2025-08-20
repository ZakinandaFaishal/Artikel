<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digitalin</title>
    <!-- Semua link CSS dan Font dipindahkan ke sini -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="bg-gray-100">

    <div class="flex h-screen">
        <!-- Sidebar -->
        <?php include 'sidebar.php'; ?>

        <!-- Konten Utama -->

        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Navbar Atas -->
            <?php include 'header.php'; ?>

            <?php
            // Logika routing halaman
            $page = isset($_GET['page']) ? $_GET['page'] : 'home';
            $allowed_pages = ['home', 'produk', 'artikel', 'event', 'galeri', 'klien', 'kontak', 'profile', 'visimisi', 'about'];

            if (in_array($page, $allowed_pages)) {
                include 'pages/' . $page . '.php';
            } else {
                include 'pages/home.php';
            }
            ?>
        </div>
    </div>

    <?php include 'footer.php'; ?>

</body>

</html>