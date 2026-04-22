<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gray-100 text-gray-700">

    <!-- Sidebar (FIXED) -->
    <aside class="fixed top-0 left-0 h-screen w-64 bg-gray-900 text-white flex flex-col shadow-lg">

        <!-- Header -->
        <div class="p-6 border-b border-gray-700">
            <h2 class="text-lg text-center font-semibold tracking-wide">
                PERPUSTAKAAN
            </h2>
        </div>

        <nav class="flex-1 p-4 space-y-2 text-sm">

            @if (auth()->user()->role === 'admin')
                <a href="/admin/dashboard"
                    class="flex items-center gap-3 px-4 py-2 rounded-xl hover:bg-gray-700 transition">
                    <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                    Dashboard
                </a>

                <a href="/admin/buku" class="flex items-center gap-3 px-4 py-2 rounded-xl hover:bg-gray-700 transition">
                    <i data-lucide="book" class="w-4 h-4"></i>
                    Data Buku
                </a>

                <a href="/admin/users"
                    class="flex items-center gap-3 px-4 py-2 rounded-xl hover:bg-gray-700 transition">
                    <i data-lucide="users" class="w-4 h-4"></i>
                    Anggota
                </a>

                <a href="/admin/transaksis"
                    class="flex items-center gap-3 px-4 py-2 rounded-xl hover:bg-gray-700 transition">
                    <i data-lucide="clipboard-list" class="w-4 h-4"></i>
                    Transaksi
                </a>
            @endif

            @if (auth()->user()->role === 'user')
                <a href="/user/dashboard"
                    class="flex items-center gap-3 px-4 py-2 rounded-xl hover:bg-gray-700 transition">
                    <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                    Dashboard
                </a>

                <a href="/user/buku" class="flex items-center gap-3 px-4 py-2 rounded-xl hover:bg-gray-700 transition">
                    <i data-lucide="book-open" class="w-4 h-4"></i>
                    Daftar Buku
                </a>

                <a href="/user/transaksi"
                    class="flex items-center gap-3 px-4 py-2 rounded-xl hover:bg-gray-700 transition">
                    <i data-lucide="clock" class="w-4 h-4"></i>
                    Pinjaman Saya
                </a>
            @endif

        </nav>

        <!-- Bottom User Section -->
        <div class="p-4 border-t border-gray-700">

            <a href="/profile" class="flex items-center gap-3 px-3 py-3 rounded-xl hover:bg-gray-800 transition">

                <div
                    class="w-10 h-10 bg-white text-gray-900 flex items-center justify-center rounded-full text-sm font-semibold">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <div class="leading-tight flex-1">
                    <p class="text-sm font-medium">
                        {{ auth()->user()->name }}
                    </p>
                    <p class="text-xs text-gray-400 capitalize">
                        {{ auth()->user()->role }}
                    </p>
                </div>

                <i data-lucide="user" class="w-4 h-4 text-gray-400"></i>
            </a>

            <form action="/logout" method="POST" class="mt-3">
                @csrf
                <button type="submit"
                    class="flex items-center gap-2 w-full px-3 py-2 rounded-xl text-sm text-red-400 hover:bg-red-500/10 transition">
                    <i data-lucide="log-out" class="w-4 h-4"></i>
                    Logout
                </button>
            </form>

        </div>y

    </aside>

    <!-- MAIN AREA (kasih margin kiri biar ga ketiban sidebar) -->
    <div class="ml-64 min-h-screen flex flex-col pt-16">
        <!-- Navbar -->
        <nav
            class="fixed top-0 left-64 right-0 bg-white border-b border-gray-200 px-6 py-4 flex justify-between items-center shadow-sm z-40">

            <h1 class="text-lg font-semibold text-gray-800">
                @yield('header')
            </h1>

        </nav>

        <!-- Content -->
        <div class="p-6 flex-1">

            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                @yield('content')
            </div>

        </div>

    </div>

    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        lucide.createIcons();
    </script>

</body>

</html>
