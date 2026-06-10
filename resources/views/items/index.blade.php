<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Barang - BorrowBox</title>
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
            
            <a href="{{ route('items.index') }}" class="flex items-center gap-3 px-3 py-2.5 bg-blue-50 text-blue-600 font-semibold rounded-xl text-sm transition">
                <i class="fa-solid fa-box w-5 text-center"></i><span>Data Barang</span>
            </a>
            
            <a href="{{ route('categories.index') }}" class="flex items-center gap-3 px-3 py-2.5 text-slate-500 font-medium rounded-xl text-sm transition">
                <i class="fa-solid fa-tags w-5 text-center"></i><span>Kategori Barang</span>
            </a>

            <a href="{{ route('borrowers.index') }}" class="flex items-center gap-3 px-3 py-2.5 text-slate-500 font-medium rounded-xl text-sm transition">
                <i class="fa-solid fa-users w-5 text-center"></i><span>Data Peminjam</span>
            </a>

            <a href="{{ route('borrowings.index') }}" class="flex items-center gap-3 px-3 py-2.5 text-slate-500 font-medium rounded-xl text-sm transition">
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
            <span class="text-xs font-semibold bg-slate-100 text-slate-600 px-2.5 py-1 rounded-md">Manajemen Sarana Prasarana</span>
            <div class="flex items-center gap-2 text-sm font-semibold text-slate-700">
                <i class="fa-regular fa-circle-user text-lg text-slate-400"></i>
                <span>{{ Auth::user()->name }}</span>
            </div>
        </header>

        <div class="p-8 max-w-7xl mx-auto">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Data Sarana & Barang</h1>
                    <p class="text-sm text-slate-500 mt-0.5">Daftar inventaris sarana sekolah.</p>
                </div>
                <a href="{{ route('items.create') }}" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2.5 rounded-xl text-sm transition shadow-md">
                    <i class="fa-solid fa-plus text-xs"></i> Tambah Barang
                </a>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full text-left table-fixed min-w-[800px]">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200">
                                <th class="p-4 pl-6 text-xs font-bold text-slate-500 uppercase w-[10%]">ID</th>
                                <th class="p-4 text-xs font-bold text-slate-500 uppercase w-[30%]">Nama Barang</th>
                                <th class="p-4 text-xs font-bold text-slate-500 uppercase w-[20%]">Kategori</th>
                                <th class="p-4 text-xs font-bold text-slate-500 uppercase text-center w-[12%]">Stok</th>
                                <th class="p-4 text-xs font-bold text-slate-500 uppercase text-center w-[13%]">Kondisi</th>
                                <th class="p-4 pr-6 text-xs font-bold text-slate-500 uppercase text-center w-[15%]">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($items as $item)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="p-4 pl-6 text-sm font-semibold text-slate-400">#{{ $item->id }}</td>
                                <td class="p-4 text-sm font-bold text-slate-800 break-words">{{ $item->nama_barang }}</td>
                                <td class="p-4 text-sm text-slate-600">
                                    <span class="inline-block bg-slate-100 text-slate-700 px-2.5 py-1 rounded-md text-xs font-medium">
                                        {{ $item->category->nama_kategori ?? 'Tanpa Kategori' }}
                                    </span>
                                </td>
                                <td class="p-4 text-sm font-bold text-slate-700 text-center">{{ $item->stock }}</td>
                                <td class="p-4 text-center">
                                    <span class="inline-block px-2.5 py-1 rounded-full text-xs font-bold bg-green-50 text-green-700 border border-green-200">
                                        {{ $item->condition }}
                                    </span>
                                </td>
                                <td class="p-4 pr-6 text-center">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <a href="{{ route('items.edit', $item->id) }}" class="p-1.5 bg-amber-50 text-amber-700 border border-amber-200 rounded-lg text-xs hover:bg-amber-100 transition"><i class="fa-solid fa-edit"></i></a>
                                        <form action="{{ route('items.destroy', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus barang [ {{ $item->nama_barang }} ] ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 bg-red-50 text-red-700 border border-red-200 rounded-lg text-xs hover:bg-red-100 transition"><i class="fa-solid fa-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="p-8 text-center text-sm text-slate-400">Belum ada data barang.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</body>
</html>