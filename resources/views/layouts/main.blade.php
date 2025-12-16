<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="d-flex">

        <!-- SIDEBAR -->
        <div class="bg-dark text-white p-3" style="width: 220px; min-height: 100vh;">
            <h5 class="mb-4">UAS Produk</h5>

            <ul class="nav flex-column">
                <li class="nav-item mb-2">
                    <a href="{{ route('dashboard') }}" class="nav-link text-white">Dashboard</a>
                </li>
                <li class="nav-item mb-2">
                    <a href="{{ route('jenis-produk.index') }}" class="nav-link text-white">Jenis Produk</a>
                </li>
                <li class="nav-item mb-2">
                    <a href="{{ route('produk.index') }}" class="nav-link text-white">Produk</a>
                </li>
            </ul>
        </div>

        <!-- CONTENT -->
        <div class="flex-fill">

            <!-- HEADER -->
            <nav class="navbar navbar-light bg-light px-4">
                <span class="navbar-text">
                    Login sebagai: <strong>{{ auth()->user()->email }}</strong>
                </span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-sm btn-danger">Logout</button>
                </form>
            </nav>

            <!-- PAGE CONTENT -->
            <div class="p-4">
                @yield('content')
            </div>

        </div>
    </div>

</body>

</html>