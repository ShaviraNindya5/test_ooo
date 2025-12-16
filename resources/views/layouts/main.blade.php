<!DOCTYPE html>
<html>

<head>
    <title>UAS Manajemen Produk</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>

<body class="bg-gray-100">
    <div class="flex">
        <aside class="w-64 bg-blue-800 text-white min-h-screen p-4">
            <h2 class="font-bold mb-4">MENU</h2>
            <a href="/dashboard">Dashboard</a><br>
            <a href="/jenis-produk">Jenis Produk</a><br>
            <a href="/produk">Produk</a>
        </aside>

        <main class="flex-1 p-6">
            @yield('content')
        </main>
    </div>
</body>

</html>