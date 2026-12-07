<!DOCTYPE html>
<html lang="en" class="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('admin_title')</title>

    <meta name="robots" content="noindex,nofollow">
    <meta name="theme-color" content="#161626">

    <link rel="icon" href="assets/images/favicon.ico" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="assets/images/favicon-32.png">
    <link rel="apple-touch-icon" href="assets/images/apple-touch-icon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    
    <script src="assets/js/tailwind.config.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="assets/css/admin.css">

    <script src="assets/js/boot.js"></script>
</head>

<body class="font-sans">

    @include('admin.layouts.sidebar')

    <div id="sbOverlay"></div>

    <div class="with-sb min-h-screen flex flex-col">

        @include('admin.layouts.header')

        <main class="flex-1 p-4 sm:p-6 max-w-[1400px] w-full mx-auto">

             @yield('admin_contents')

        </main>

        @include('admin.layouts.footer')

    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
    <script src="assets/js/seed.js"></script>
    <script src="assets/js/admin-config.js"></script>
    <script src="assets/js/store.js"></script>
    <script src="assets/js/admin.js"></script>

    <script>
        document.getElementById("yr").textContent = new Date().getFullYear()
    </script>

    <script src="assets/js/dashboard.js"></script>

</body>

</html>
