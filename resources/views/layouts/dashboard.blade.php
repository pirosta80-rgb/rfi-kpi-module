<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'RFI KPI System')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">
    <!-- Navbar -->
    <nav class="bg-white shadow-md p-4 fixed top-0 left-0 right-0 z-50">
        <div class="container mx-auto flex justify-between items-center">
            <div class="flex items-center gap-4">
                <h1 class="text-xl font-bold text-blue-600">📋 RFI KPI System</h1>
            </div>
            <div class="flex items-center gap-4">
                <span class="text-gray-700 text-sm">
                    {{ Auth::user()->name }}
                    <span class="px-2 py-1 bg-gray-200 rounded text-xs font-semibold">
                        {{ ucfirst(Auth::user()->role) }}
                    </span>
                </span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-red-600 hover:text-red-800 text-sm font-medium">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Sidebar & Content -->
    <div class="flex pt-16">
        <!-- Sidebar -->
        <aside class="w-64 bg-white shadow-md h-screen fixed left-0 top-16 overflow-y-auto">
            <div class="p-4">
                <nav class="space-y-1">
                    <!-- Dashboard -->
                    <a href="{{ route('dashboard') }}"
                        class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-blue-50 transition {{ request()->routeIs('dashboard') ? 'bg-blue-50 text-blue-600' : 'text-gray-700' }}">
                        <span>📊</span>
                        <span>Dashboard</span>
                    </a>

                    <!-- Menu berdasarkan role -->
                    @if (Auth::user()->role == 'admin')
                        <!-- Admin Menu -->
                        <div class="px-4 py-2 text-xs font-semibold text-gray-400 uppercase">Master Data</div>

                        <a href="{{ route('admin.users.index') }}"
                            class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-blue-50 transition {{ request()->routeIs('admin.users.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-700' }}">
                            <span>👥</span>
                            <span>Manage Users</span>
                        </a>
                        <a href="{{ route('admin.projects.index') }}"
                            class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-blue-50 transition {{ request()->routeIs('admin.projects.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-700' }}">
                            <span>📁</span>
                            <span>Projects</span>
                        </a>
                        <a href="{{ route('admin.sequences.index') }}"
                            class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-blue-50 transition {{ request()->routeIs('admin.sequences.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-700' }}">
                            <span>⚙️</span>
                            <span>SLA / Inspection Sequences</span>
                        </a>
                    @endif

                    @if (Auth::user()->role == 'produksi')
                        <!-- Produksi Menu -->
                        <a href="{{ route('produksi.rfi.index') }}"
                            class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-blue-50 transition {{ request()->routeIs('produksi.rfi.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-700' }}">
                            <span>📋</span>
                            <span>Daftar RFI Saya</span>
                        </a>
                        <a href="{{ route('produksi.rfi.create') }}"
                            class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-blue-50 transition {{ request()->routeIs('produksi.rfi.create') ? 'bg-blue-50 text-blue-600' : 'text-gray-700' }}">
                            <span>➕</span>
                            <span>Buat RFI Baru</span>
                        </a>
                    @endif

                    @if (Auth::user()->role == 'qc')
                        <!-- QC Menu -->
                        <a href="#"
                            class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-blue-50 transition text-gray-700">
                            <span>📥</span>
                            <span>Antrian RFI</span>
                        </a>
                        <a href="#"
                            class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-blue-50 transition text-gray-700">
                            <span>🔄</span>
                            <span>RFI In Progress</span>
                        </a>
                        <a href="#"
                            class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-blue-50 transition text-gray-700">
                            <span>✅</span>
                            <span>Riwayat Inspeksi</span>
                        </a>
                    @endif
                </nav>

                <!-- Divider -->
                <hr class="my-4">

                <!-- User Info -->
                <div class="px-4 py-2">
                    <p class="text-xs text-gray-500">Login sebagai:</p>
                    <p class="text-sm font-semibold text-gray-700">{{ Auth::user()->email }}</p>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="ml-64 flex-1 p-6 mt-16">
            @yield('content')
        </main>
    </div>

    <script>
        // Optional: tambahkan JavaScript untuk mobile responsive
        console.log('RFI KPI System ready!');
    </script>
</body>

</html>
