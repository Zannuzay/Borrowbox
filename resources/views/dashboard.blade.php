<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - BorrowBox</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link class="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="bg-slate-50 min-h-screen flex font-sans text-slate-800">

    <aside class="w-64 bg-white border-r border-slate-200 flex flex-col justify-between fixed h-full z-10 shadow-xs">
        <div>
            <div class="p-6 border-b border-slate-100 flex items-center gap-3">
                <div class="bg-blue-600 text-white font-black text-lg px-3 py-1.5 rounded-xl tracking-wider shadow-sm">
                    B<span class="text-blue-200">Box</span>
                </div>
                <span class="font-extrabold text-xl tracking-tight text-slate-800">Borrow<span class="text-blue-600">Box</span></span>
            </div>

            <div class="p-4 space-y-1">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest px-3 mb-2">Menu Utama</p>
                
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 {{ Request::is('dashboard') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-500 font-medium' }} rounded-xl text-sm transition">
                    <i class="fa-solid fa-chart-pie text-base"></i><span>Dashboard</span>
                </a>

                <a href="{{ route('items.index') }}" class="flex items-center gap-3 px-3 py-2.5 {{ Request::is('items*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-500 font-medium' }} rounded-xl text-sm transition">
                    <i class="fa-solid fa-box text-base"></i><span>Data Barang</span>
                </a>

                <a href="{{ route('categories.index') }}" class="flex items-center gap-3 px-3 py-2.5 {{ Request::is('categories*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-500 font-medium' }} rounded-xl text-sm transition">
                    <i class="fa-solid fa-tags text-base"></i><span>Kategori Barang</span>
                </a>

                <a href="{{ route('borrowers.index') }}" class="flex items-center gap-3 px-3 py-2.5 {{ Request::is('borrowers*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-500 font-medium' }} rounded-xl text-sm transition">
                    <i class="fa-solid fa-users text-base"></i><span>Data Peminjam</span>
                </a>

                <a href="{{ route('borrowings.index') }}" class="flex items-center gap-3 px-3 py-2.5 {{ Request::is('borrowings*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-500 font-medium' }} rounded-xl text-sm transition">
                    <i class="fa-solid fa-handshake text-base"></i><span>Peminjaman Barang</span>
                </a>
            </div>
        </div>

        <div class="p-4 border-t border-slate-100">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-3 py-2.5 text-red-600 hover:bg-red-50 rounded-xl font-semibold text-sm transition text-left">
                    <i class="fa-solid fa-arrow-right-from-bracket text-base"></i>
                    <span>Keluar / Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 pl-64">
        <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-8 sticky top-0 z-9">
            <div class="flex items-center gap-2">
                <span class="text-xs font-semibold bg-slate-100 text-slate-600 px-2.5 py-1 rounded-md">UKK RPL 2026</span>
            </div>
            <div class="flex items-center gap-2 text-sm font-semibold text-slate-700">
                <i class="fa-regular fa-circle-user text-lg text-slate-400"></i>
                <span>{{ Auth::user()->name }}</span>
            </div>
        </header>

        <div class="p-8 max-w-7xl mx-auto">
            <div class="mb-8">
                <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Selamat Datang di BorrowBox 👋</h1>
                <p class="text-sm text-slate-500 mt-0.5">Sistem monitoring sarana, prasarana, dan fasilitas sekolah.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white p-6 rounded-2xl shadow-xs border border-slate-200 flex justify-between items-center">
                    <div>
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Barang</span>
                        <h3 class="text-3xl font-extrabold text-slate-800 mt-1">{{ $totalBarang }}</h3>
                    </div>
                    <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center text-blue-600 text-xl shadow-xs">
                        <i class="fa-solid fa-box"></i>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-xs border border-slate-200 flex justify-between items-center">
                    <div>
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Kategori</span>
                        <h3 class="text-3xl font-extrabold text-slate-800 mt-1">{{ $totalKategori }}</h3>
                    </div>
                    <div class="w-12 h-12 bg-emerald-50 rounded-xl flex items-center justify-center text-emerald-600 text-xl shadow-xs">
                        <i class="fa-solid fa-tags"></i>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-xs border border-slate-200 flex justify-between items-center">
                    <div>
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Peminjam</span>
                        <h3 class="text-3xl font-extrabold text-slate-800 mt-1">{{ $totalPeminjam }}</h3>
                    </div>
                    <div class="w-12 h-12 bg-purple-50 rounded-xl flex items-center justify-center text-purple-600 text-xl shadow-xs">
                        <i class="fa-solid fa-users"></i>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-xs border border-slate-200 flex justify-between items-center">
                    <div>
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Transaksi</span>
                        <h3 class="text-3xl font-extrabold text-slate-800 mt-1">{{ $totalTransaksi }}</h3>
                    </div>
                    <div class="w-12 h-12 bg-amber-50 rounded-xl flex items-center justify-center text-amber-600 text-xl shadow-xs">
                        <i class="fa-solid fa-handshake"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-xs border border-slate-200 p-6 sm:p-8">
                <h2 class="text-base font-bold text-slate-800 mb-1">Akses Cepat Fasilitas</h2>
                <p class="text-slate-400 text-xs mb-6">Pilih menu di bawah ini untuk mulai mengelola database sistem:</p>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <a href="{{ route('categories.index') }}" class="flex items-center justify-between p-4 bg-blue-50/50 border border-blue-100/70 hover:bg-blue-50 text-blue-700 rounded-xl font-semibold text-sm transition group">
                        <div class="flex items-center gap-3">
                            <i class="fa-solid fa-tags"></i>
                            <span>Buka Halaman Kategori</span>
                        </div>
                        <span class="transform group-hover:translate-x-1 transition">&rarr;</span>
                    </a>

                    <a href="{{ route('items.index') }}" class="flex items-center justify-between p-4 bg-emerald-50/50 border border-emerald-100/70 hover:bg-emerald-50 text-emerald-700 rounded-xl font-semibold text-sm transition group">
                        <div class="flex items-center gap-3">
                            <i class="fa-solid fa-box"></i>
                            <span>Buka Manajemen Barang (Items)</span>
                        </div>
                        <span class="transform group-hover:translate-x-1 transition">&rarr;</span>
                    </a>
                </div>
            </div>
        </div>
    </main>
</body>
</html>