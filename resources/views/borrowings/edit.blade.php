<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Peminjaman - BorrowBox</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="bg-slate-50 min-h-screen flex font-sans text-slate-800">

    <aside class="w-64 bg-white border-r border-slate-200 flex flex-col justify-between fixed h-full z-10 shadow-sm">
        <div class="p-4 space-y-1">
            <div class="p-4 font-extrabold text-xl text-slate-800 mb-4">Borrow<span class="text-blue-600">Box</span></div>
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 text-slate-500 font-medium rounded-xl text-sm transition">
                <i class="fa-solid fa-chart-pie w-5 text-center"></i><span>Dashboard</span>
            </a>
            <a href="{{ route('items.index') }}" class="flex items-center gap-3 px-3 py-2.5 text-slate-500 font-medium rounded-xl text-sm transition">
                <i class="fa-solid fa-box w-5 text-center"></i><span>Data Barang</span>
            </a>
            <a href="{{ route('categories.index') }}" class="flex items-center gap-3 px-3 py-2.5 text-slate-500 font-medium rounded-xl text-sm transition">
                <i class="fa-solid fa-tags w-5 text-center"></i><span>Kategori Barang</span>
            </a>
            <a href="{{ route('borrowers.index') }}" class="flex items-center gap-3 px-3 py-2.5 text-slate-500 font-medium rounded-xl text-sm transition">
                <i class="fa-solid fa-users w-5 text-center"></i><span>Data Peminjam</span>
            </a>
            <a href="{{ route('borrowings.index') }}" class="flex items-center gap-3 px-3 py-2.5 bg-blue-50 text-blue-600 font-semibold rounded-xl text-sm transition">
                <i class="fa-solid fa-handshake w-5 text-center"></i><span>Peminjaman Barang</span>
            </a>
        </div>
        <div class="p-4 border-t border-slate-100">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-3 py-2.5 text-red-600 hover:bg-red-50 rounded-xl font-semibold text-sm transition text-left">
                    <i class="fa-solid fa-arrow-right-from-bracket text-base"></i><span>Keluar / Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 pl-64">
        <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-8 sticky top-0 z-9">
            <span class="text-xs font-semibold bg-slate-100 text-slate-600 px-2.5 py-1 rounded-md">Log Transaksi Logistik</span>
            <div class="flex items-center gap-2 text-sm font-semibold text-slate-700">
                <i class="fa-regular fa-circle-user text-lg text-slate-400"></i>
                <span>{{ Auth::user()->name }}</span>
            </div>
        </header>

        <div class="p-8 max-w-2xl mx-auto">
            <div class="mb-6">
                <a href="{{ route('borrowings.index') }}" class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-slate-800 transition font-medium">
                    <i class="fa-solid fa-arrow-left text-xs"></i> Kembali ke Riwayat Transaksi
                </a>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
                <div class="border-b border-slate-100 pb-4 mb-6">
                    <h1 class="text-xl font-bold text-slate-900 tracking-tight">Form Edit Transaksi Peminjaman</h1>
                    <p class="text-xs text-slate-400 mt-1">Ubah data transaksi peminjaman sarana dengan valid dan aman.</p>
                </div>

                <form action="{{ route('borrowings.update', $borrowing->id) }}" method="POST" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-2">Nama Peminjam</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400 pointer-events-none">
                                <i class="fa-solid fa-user-tag text-sm"></i>
                            </span>
                            
                            <select name="borrower_id" required
                                    class="block w-full pl-10 pr-10 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-semibold text-slate-800 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition appearance-none cursor-pointer">
                                @foreach($borrowers as $borrower)
                                    <option value="{{ $borrower->id }}" {{ $borrower->id == $borrowing->borrower_id ? 'selected' : '' }}>
                                        {{ $borrower->nama }}
                                    </option>
                                @endforeach
                            </select>
                            
                            <span class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 pointer-events-none">
                                <i class="fa-solid fa-chevron-down text-xs"></i>
                            </span>
                        </div>
                        <p class="text-[11px] text-blue-500 font-medium mt-1">✨ Nama peminjam lama otomatis terpilih secara tepat.</p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-2">Barang Inventaris</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400 pointer-events-none">
                                <i class="fa-solid fa-box text-sm"></i>
                            </span>
                            <select name="item_id" required
                                    class="block w-full pl-10 pr-10 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-semibold text-slate-800 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition appearance-none cursor-pointer">
                                @foreach($items as $item)
                                    <option value="{{ $item->id }}" {{ $item->id == $borrowing->item_id ? 'selected' : '' }}>
                                        {{ $item->nama_barang }}
                                    </option>
                                @endforeach
                            </select>
                            <span class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 pointer-events-none">
                                <i class="fa-solid fa-chevron-down text-xs"></i>
                            </span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-2">Tanggal Pinjam</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400 pointer-events-none">
                                    <i class="fa-regular fa-calendar-plus text-sm"></i>
                                </span>
                                <input type="date" name="tanggal_pinjam" value="{{ $borrowing->tanggal_pinjam }}" required
                                       class="block w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium text-slate-800 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-2">Tanggal Pengembalian</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400 pointer-events-none">
                                    <i class="fa-regular fa-calendar-check text-sm"></i>
                                </span>
                                <input type="date" name="tanggal_kembali" value="{{ $borrowing->tanggal_kembali }}"
                                       class="block w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium text-slate-800 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition">
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-2">Status Transaksi</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400 pointer-events-none">
                                <i class="fa-solid fa-circle-info text-sm"></i>
                            </span>
                            <select name="status" required
                                    class="block w-full pl-10 pr-10 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-semibold text-slate-800 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition appearance-none cursor-pointer">
                                <option value="Dipinjam" {{ $borrowing->status == 'Dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                                <option value="Dikembalikan" {{ $borrowing->status == 'Dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                            </select>
                            <span class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 pointer-events-none">
                                <i class="fa-solid fa-chevron-down text-xs"></i>
                            </span>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                        <a href="{{ route('borrowings.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold text-slate-600 hover:bg-slate-50 transition">Batal</a>
                        <button type="submit" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2.5 rounded-xl text-sm transition shadow-md shadow-blue-500/10">
                            <i class="fa-solid fa-pen-to-square text-xs"></i> Perbarui Transaksi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>
</body>
</html>