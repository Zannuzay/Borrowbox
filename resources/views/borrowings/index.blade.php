<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peminjaman Barang - BorrowBox</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="bg-slate-50 min-h-screen flex font-sans text-slate-800">

    <!-- SIDEBAR NAVIGASI INTEGRASI UTUH -->
    <aside class="w-64 bg-white border-r border-slate-200 flex flex-col justify-between fixed h-full z-10 shadow-xs">
        <div class="p-4 space-y-1">
            <div class="p-4 font-extrabold text-xl text-slate-800 mb-4">Borrow<span class="text-blue-600">Box</span></div>
            
            <!-- Dashboard -->
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 {{ Request::is('dashboard') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-500 font-medium' }} rounded-xl text-sm transition">
                <i class="fa-solid fa-chart-pie w-5 text-center"></i><span>Dashboard</span>
            </a>
            
            <!-- Data Barang -->
            <a href="{{ route('items.index') }}" class="flex items-center gap-3 px-3 py-2.5 {{ Request::is('items*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-500 font-medium' }} rounded-xl text-sm transition">
                <i class="fa-solid fa-box w-5 text-center"></i><span>Data Barang</span>
            </a>
            
            <!-- Kategori Barang -->
            <a href="{{ route('categories.index') }}" class="flex items-center gap-3 px-3 py-2.5 {{ Request::is('categories*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-500 font-medium' }} rounded-xl text-sm transition">
                <i class="fa-solid fa-tags w-5 text-center"></i><span>Kategori Barang</span>
            </a>

            <!-- Data Peminjam (Borrower) -->
            <a href="{{ route('borrowers.index') }}" class="flex items-center gap-3 px-3 py-2.5 {{ Request::is('borrowers*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-500 font-medium' }} rounded-xl text-sm transition">
                <i class="fa-solid fa-users w-5 text-center"></i><span>Data Peminjam</span>
            </a>

            <!-- Peminjaman Barang (Aktif) -->
            <a href="{{ route('borrowings.index') }}" class="flex items-center gap-3 px-3 py-2.5 {{ Request::is('borrowings*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-500 font-medium' }} rounded-xl text-sm transition">
                <i class="fa-solid fa-handshake w-5 text-center"></i><span>Peminjaman Barang</span>
            </a>
        </div>

        <!-- TOMBOL LOGOUT -->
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
        <!-- HEADER -->
        <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-8 sticky top-0 z-9">
            <span class="text-xs font-semibold bg-slate-100 text-slate-600 px-2.5 py-1 rounded-md">Log Transaksi Logistik</span>
            <div class="flex items-center gap-2 text-sm font-semibold text-slate-700">
                <i class="fa-regular fa-circle-user text-lg text-slate-400"></i>
                <span>{{ Auth::user()->name }}</span>
            </div>
        </header>

        <!-- KONTEN -->
        <div class="p-8 max-w-7xl mx-auto">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Sirkulasi Peminjaman</h1>
                    <p class="text-sm text-slate-500 mt-0.5">Kelola sirkulasi peminjaman sarana sekolah.</p>
                </div>
                <a href="{{ route('borrowings.create') }}" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2.5 rounded-xl text-sm transition shadow-md">
                    <i class="fa-solid fa-plus text-xs"></i> Tambah Peminjaman
                </a>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200">
                                <th class="p-4 pl-6 text-xs font-bold text-slate-500 uppercase w-20">ID</th>
                                <th class="p-4 text-xs font-bold text-slate-500 uppercase">Nama Peminjam</th>
                                <th class="p-4 text-xs font-bold text-slate-500 uppercase">Barang Dipinjam</th>
                                <th class="p-4 text-xs font-bold text-slate-500 uppercase">Tgl Pinjam</th>
                                <th class="p-4 text-xs font-bold text-slate-500 uppercase">Tgl Kembali</th>
                                <th class="p-4 text-xs font-bold text-slate-500 uppercase text-center w-36">Status</th>
                                <th class="p-4 pr-6 text-xs font-bold text-slate-500 uppercase text-center w-44">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($borrowings as $borrowing)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="p-4 pl-6 text-sm font-semibold text-slate-400">#{{ $borrowing->id }}</td>
                                
                                <td class="p-4 text-sm font-bold text-slate-800">
                                    {{ $borrowing->borrower->nama ?? 'N/A' }}
                                </td>
                                
                                <td class="p-4 text-sm font-medium text-slate-700">
                                    {{ $borrowing->item->nama_barang ?? 'N/A' }}
                                </td>
                                
                                <td class="p-4 text-sm text-slate-600 font-mono">
                                    {{ $borrowing->tanggal_pinjam }}
                                </td>
                                
                                <td class="p-4 text-sm text-slate-600 font-mono">
                                    {{ $borrowing->tanggal_kembali ?? '-' }}
                                </td>
                                
                                <td class="p-4 text-center">
                                    <!-- BADGE STATUS OTOMATIS BERDASARKAN KATA KUNCI STATUS -->
                                    @if(strcode_contains(strtolower($borrowing->status), 'kembali') || strtolower($borrowing->status) == 'done' || strtolower($borrowing->status) == 'returned')
                                        <span class="inline-block px-2.5 py-1 rounded-full text-xs font-bold bg-green-50 text-green-700 border border-green-200">
                                            {{ $borrowing->status }}
                                        </span>
                                    @else
                                        <span class="inline-block px-2.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                            {{ $borrowing->status }}
                                        </span>
                                    @endif
                                </td>
                                
                                <td class="p-4 pr-6 text-center">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <a href="{{ route('borrowings.edit', $borrowing->id) }}" class="p-1.5 bg-amber-50 text-amber-700 border border-amber-200 rounded-lg text-xs hover:bg-amber-100 transition" title="Ubah Transaksi/Kembalikan">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                        
                                        <!-- FORM HAPUS LOG DENGAN POP-UP KONFIRMASI -->
                                        <form action="{{ route('borrowings.destroy', $borrowing->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data log peminjaman ini dari sistem?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 bg-red-50 text-red-700 border border-red-200 rounded-lg text-xs hover:bg-red-100 transition" title="Hapus Catatan">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="p-8 text-center text-sm text-slate-400">Belum ada riwayat peminjaman barang.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    @php
        // Pembantu inline kecil jika laravel directive tidak mendukung str_contains secara native di blade lama
        function strcode_contains($haystack, $needle) {
            return $needle !== '' && mb_strpos($haystack, $needle) !== false;
        }
    @endphp
</body>
</html>