<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kategori - BorrowBox</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center font-sans text-slate-800">

    <div class="bg-white p-8 rounded-2xl border border-slate-200 shadow-xl max-w-md w-full mx-4">
        <a href="{{ route('categories.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-blue-600 hover:text-blue-700 mb-6 transition">
            <i class="fa-solid fa-arrow-left text-xs"></i> Kembali
        </a>

        <div class="mb-6">
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Tambah Kategori Baru</h1>
            <p class="text-sm text-slate-500 mt-0.5">Masukkan nama kelompok fasilitas sekolah.</p>
        </div>

        <form action="{{ route('categories.store') }}" method="POST" class="space-y-5">
            @csrf <div>
                <label for="nama_kategori" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Nama Kategori</label>
                <input type="text" name="nama_kategori" id="nama_kategori" required placeholder="Contoh: Alat Olahraga, Elektronik, Buku" 
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-50/50 transition bg-slate-50/50">
                @error('nama_kategori')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-xl text-sm transition shadow-md flex items-center justify-center gap-2">
                <i class="fa-solid fa-floppy-disk"></i> Simpan Kategori
            </button>
        </form>
    </div>

</body>
</html>