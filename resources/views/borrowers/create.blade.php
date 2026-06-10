<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Peminjam - BorrowBox</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="bg-slate-50 min-h-screen flex font-sans text-slate-800">

    <aside class="w-64 bg-white border-r border-slate-200 flex flex-col justify-between fixed h-full z-10 shadow-xs">
        <div class="p-4 space-y-1">
            <div class="p-4 font-extrabold text-xl text-slate-800 mb-4">Borrow<span class="text-blue-600">Box</span></div>
            
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 {{ Request::is('dashboard') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-500 font-medium' }} rounded-xl text-sm transition">
                <i class="fa-solid fa-chart-pie w-5 text-center"></i><span>Dashboard</span>
            </a>
            
            <a href="{{ route('items.index') }}" class="flex items-center gap-3 px-3 py-2.5 {{ Request::is('items*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-500 font-medium' }} rounded-xl text-sm transition">
                <i class="fa-solid fa-box w-5 text-center"></i><span>Data Barang</span>
            </a>
            
            <a href="{{ route('categories.index') }}" class="flex items-center gap-3 px-3 py-2.5 {{ Request::is('categories*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-500 font-medium' }} rounded-xl text-sm transition">
                <i class="fa-solid fa-tags w-5 text-center"></i><span>Kategori Barang</span>
            </a>

            <a href="{{ route('borrowers.index') }}" class="flex items-center gap-3 px-3 py-2.5 {{ Request::is('borrowers*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-500 font-medium' }} rounded-xl text-sm transition">
                <i class="fa-solid fa-users w-5 text-center"></i><span>Data Peminjam</span>
            </a>

            <a href="{{ route('borrowings.index') }}" class="flex items-center gap-3 px-3 py-2.5 {{ Request::is('borrowings*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-500 font-medium' }} rounded-xl text-sm transition">
                <i class="fa-solid fa-handshake w-5 text-center"></i><span>Peminjaman Barang</span>
            </a>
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
            <span class="text-xs font-semibold bg-slate-100 text-slate-600 px-2.5 py-1 rounded-md">Manajemen Keanggotaan</span>
            <div class="flex items-center gap-2 text-sm font-semibold text-slate-700">
                <i class="fa-regular fa-circle-user text-lg text-slate-400"></i>
                <span>{{ Auth::user()->name }}</span>
            </div>
        </header>

        <div class="p-8 max-w-2xl mx-auto">
            <div class="mb-6">
                <a href="{{ route('borrowers.index') }}" class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-slate-800 transition font-medium">
                    <i class="fa-solid fa-arrow-left text-xs"></i> Kembali ke Daftar Peminjam
                </a>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
                <div class="border-b border-slate-100 pb-4 mb-6">
                    <h1 class="text-xl font-bold text-slate-900 tracking-tight">Form Tambah Peminjam</h1>
                    <p class="text-xs text-slate-400 mt-1">Masukkan informasi data siswa atau peminjam baru secara valid.</p>
                </div>

                <form action="{{ route('borrowers.store') }}" method="POST" class="space-y-5">
                    @csrf

                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-2">Nama Lengkap</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <i class="fa-solid fa-user text-sm"></i>
                            </span>
                            <input type="text" name="nama" placeholder="Contoh: Ahmad Subarjo" required
                                   class="block w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium text-slate-800 placeholder-slate-400 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-2">Kelas / Tingkat</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <i class="fa-solid fa-graduation-cap text-sm"></i>
                            </span>
                            <input type="text" name="kelas" placeholder="Contoh: XII RPL 1" required
                                   class="block w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium text-slate-800 placeholder-slate-400 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-2">Nomor Handphone</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <i class="fa-solid fa-phone text-sm"></i>
                            </span>
                            <input type="text" name="no_hp" placeholder="Contoh: 081234567xxx" required
                                   class="block w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium text-slate-800 placeholder-slate-400 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition font-mono">
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                        <a href="{{ route('borrowers.index') }}" 
                           class="px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold text-slate-600 hover:bg-slate-50 transition">
                            Batal
                        </a>
                        <button type="submit" 
                                class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2.5 rounded-xl text-sm transition shadow-md shadow-blue-500/10">
                            <i class="fa-solid fa-floppy-disk text-xs"></i> Simpan Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>
</body>
</html>