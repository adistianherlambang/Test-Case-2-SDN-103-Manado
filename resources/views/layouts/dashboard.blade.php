<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SDN 103 Manado') - Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-gray-100 font-sans antialiased">

    <!-- Mobile Overlay -->
    <div id="mobile-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-20 hidden lg:hidden" onclick="toggleSidebar()"></div>

    <!-- Sidebar -->
    <div class="flex h-screen overflow-hidden relative">
        <aside id="sidebar" class="fixed inset-y-0 left-0 z-30 w-64 bg-blue-900 text-white flex flex-col transition-transform duration-300 transform -translate-x-full lg:relative lg:translate-x-0">
            <div class="flex items-center justify-center h-20 border-b border-blue-800 px-4">
                <div class="text-center">
                    <div class="text-lg font-bold leading-tight">SDN 103 Manado</div>
                    <div class="text-xs text-blue-300 capitalize">{{ auth()->user()->role }}</div>
                </div>
            </div>

            <nav class="flex-1 overflow-y-auto py-4">
                @if(auth()->user()->role === 'admin')
                    <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')" icon="home">Dashboard</x-nav-link>
                    <div class="px-4 pt-4 pb-1 text-xs uppercase text-blue-400 font-semibold tracking-wider">Akademik</div>
                    <x-nav-link :href="route('admin.siswa.index')"    :active="request()->routeIs('admin.siswa*')"    icon="users">Siswa</x-nav-link>
                    <x-nav-link :href="route('admin.guru.index')"     :active="request()->routeIs('admin.guru*')"     icon="user-tie">Guru</x-nav-link>
                    <x-nav-link :href="route('admin.kelas.index')"    :active="request()->routeIs('admin.kelas*')"    icon="school">Kelas</x-nav-link>
                    <x-nav-link :href="route('admin.mapel.index')"    :active="request()->routeIs('admin.mapel*')"    icon="book">Mata Pelajaran</x-nav-link>
                    <x-nav-link :href="route('admin.jadwal.index')"   :active="request()->routeIs('admin.jadwal*')"   icon="calendar">Jadwal</x-nav-link>
                    <x-nav-link :href="route('admin.nilai.index')"    :active="request()->routeIs('admin.nilai*')"    icon="star">Nilai</x-nav-link>
                    <x-nav-link :href="route('admin.presensi.index')" :active="request()->routeIs('admin.presensi*')" icon="check-square">Presensi</x-nav-link>
                    <div class="px-4 pt-4 pb-1 text-xs uppercase text-blue-400 font-semibold tracking-wider">E-Learning</div>
                    <x-nav-link :href="route('admin.materi.index')"   :active="request()->routeIs('admin.materi*')"   icon="file-alt">Materi</x-nav-link>
                    <x-nav-link :href="route('admin.tugas.index')"    :active="request()->routeIs('admin.tugas*')"    icon="tasks">Tugas</x-nav-link>
                    <div class="px-4 pt-4 pb-1 text-xs uppercase text-blue-400 font-semibold tracking-wider">Konten</div>
                    <x-nav-link :href="route('admin.berita.index')"     :active="request()->routeIs('admin.berita*')"     icon="newspaper">Berita</x-nav-link>
                    <x-nav-link :href="route('admin.pengumuman.index')" :active="request()->routeIs('admin.pengumuman*')" icon="bullhorn">Pengumuman</x-nav-link>
                    <x-nav-link :href="route('admin.pengaduan.index')"  :active="request()->routeIs('admin.pengaduan*')"  icon="exclamation-circle">Pengaduan</x-nav-link>
                    <x-nav-link :href="route('admin.kalender.index')"   :active="request()->routeIs('admin.kalender*')"   icon="calendar-alt">Kalender</x-nav-link>
                    <div class="px-4 pt-4 pb-1 text-xs uppercase text-blue-400 font-semibold tracking-wider">Sistem</div>
                    <x-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users*')" icon="cog">Manajemen User</x-nav-link>

                @elseif(auth()->user()->role === 'guru')
                    <x-nav-link :href="route('guru.dashboard')"  :active="request()->routeIs('guru.dashboard')"  icon="home">Dashboard</x-nav-link>
                    <x-nav-link :href="route('guru.jadwal')"     :active="request()->routeIs('guru.jadwal')"     icon="calendar">Jadwal</x-nav-link>
                    <x-nav-link :href="route('guru.materi')"     :active="request()->routeIs('guru.materi')"     icon="file-alt">Materi</x-nav-link>
                    <x-nav-link :href="route('guru.tugas')"      :active="request()->routeIs('guru.tugas')"      icon="tasks">Tugas</x-nav-link>
                    <x-nav-link :href="route('guru.nilai')"      :active="request()->routeIs('guru.nilai')"      icon="star">Input Nilai</x-nav-link>
                    <x-nav-link :href="route('guru.presensi')"   :active="request()->routeIs('guru.presensi')"   icon="check-square">Presensi</x-nav-link>

                @elseif(auth()->user()->role === 'siswa')
                    <x-nav-link :href="route('siswa.dashboard')"  :active="request()->routeIs('siswa.dashboard')"  icon="home">Dashboard</x-nav-link>
                    <x-nav-link :href="route('siswa.jadwal')"     :active="request()->routeIs('siswa.jadwal')"     icon="calendar">Jadwal</x-nav-link>
                    <x-nav-link :href="route('siswa.materi')"     :active="request()->routeIs('siswa.materi')"     icon="file-alt">Materi</x-nav-link>
                    <x-nav-link :href="route('siswa.tugas')"      :active="request()->routeIs('siswa.tugas')"      icon="tasks">Tugas</x-nav-link>
                    <x-nav-link :href="route('siswa.nilai')"      :active="request()->routeIs('siswa.nilai')"      icon="star">Nilai</x-nav-link>
                    <x-nav-link :href="route('siswa.presensi')"   :active="request()->routeIs('siswa.presensi')"   icon="check-square">Presensi</x-nav-link>
                    <x-nav-link :href="route('siswa.pengumuman')" :active="request()->routeIs('siswa.pengumuman')" icon="bullhorn">Pengumuman</x-nav-link>

                @elseif(auth()->user()->role === 'orang_tua')
                    <x-nav-link :href="route('ortu.dashboard')"  :active="request()->routeIs('ortu.dashboard')"  icon="home">Dashboard</x-nav-link>
                    <x-nav-link :href="route('ortu.nilai')"      :active="request()->routeIs('ortu.nilai')"      icon="star">Nilai Anak</x-nav-link>
                    <x-nav-link :href="route('ortu.presensi')"   :active="request()->routeIs('ortu.presensi')"   icon="check-square">Kehadiran</x-nav-link>
                    <x-nav-link :href="route('ortu.pengumuman')" :active="request()->routeIs('ortu.pengumuman')" icon="bullhorn">Pengumuman</x-nav-link>
                @endif
            </nav>

            <div class="border-t border-blue-800 p-4">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-8 h-8 rounded-full bg-blue-600 flex items-center justify-center text-sm font-bold">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm font-medium truncate">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-blue-400 truncate">{{ auth()->user()->email }}</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-sm text-red-300 hover:text-white hover:bg-red-700 rounded px-3 py-1.5 text-left transition">
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Topbar -->
            <header class="bg-white border-b border-gray-200 px-4 md:px-6 py-4 flex flex-col md:flex-row md:items-center justify-between gap-3 z-10">
                <div class="flex items-center gap-3 md:gap-4">
                    <button onclick="toggleSidebar()" class="text-gray-500 hover:text-gray-700 focus:outline-none lg:hidden mt-1">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>
                    <h1 class="text-xl font-semibold text-gray-800">@yield('header', 'Dashboard')</h1>
                </div>
                <div class="flex items-center gap-4 text-sm text-gray-500 pl-9 md:pl-0">
                    <a href="/" target="_blank" class="hover:text-blue-600">← Halaman Publik</a>
                    <span class="hidden sm:inline">{{ now()->format('d M Y') }}</span>
                </div>
            </header>

            <!-- Flash Messages -->
            <div class="px-6 pt-4">
                @if(session('success'))
                    <div class="bg-green-50 border border-green-200 text-green-800 rounded-lg px-4 py-3 mb-4 flex items-center justify-between">
                        <span>{{ session('success') }}</span>
                        <button onclick="this.parentElement.remove()" class="text-green-500 hover:text-green-700">✕</button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="bg-red-50 border border-red-200 text-red-800 rounded-lg px-4 py-3 mb-4 flex items-center justify-between">
                        <span>{{ session('error') }}</span>
                        <button onclick="this.parentElement.remove()" class="text-red-500 hover:text-red-700">✕</button>
                    </div>
                @endif
            </div>

            <!-- Page Content -->
            <main class="flex-1 overflow-y-auto p-6">
                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('mobile-overlay');
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }
    </script>
</body>
</html>
