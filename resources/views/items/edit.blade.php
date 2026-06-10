<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Barang - BorrowBox</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="bg-slate-50 min-h-screen flex font-sans text-slate-800">

    <aside class="w-64 bg-white border-r border-slate-200 flex flex-col justify-between fixed h-full z-10 shadow-xs">
        <div class="p-4 space-y-1">
            <div class="p-4 font-extrabold text-xl text-slate-800 mb-4">Borrow<span class="text-blue-600">Box</span></div>
            <a href="/dashboard" class="flex items-center gap-3 px-3 py-2.5 text-slate-500 rounded-xl font-medium text-sm"><i class="fa-solid fa-chart-pie"></i><span>Dashboard</span></a>
            <a href="/items" class="flex items-center gap-3 px-3 py-2.5 bg-blue-50 text-blue-600 rounded-xl font-semibold text-sm"><i class="fa-solid fa-box"></i><span>Data Barang</span></a>
            <a href="/categories" class="flex items-center gap-3 px-3 py-2.5 text-slate-500 rounded-xl font-medium text-sm"><i class="fa-solid fa-tags"></i><span>Kategori Barang</span></a>
        </div>
    </aside>

    <main class="flex-1 pl-64">
        <div class="p-8 max-w-2xl mx-auto">
            <div class="mb-6">
                <a href="/items" class="text-xs font-bold text-blue-600 hover:underline">
                    <i class="fa-solid fa-arrow-left mr-1"></i> Kembali
                </a>
            </div>
            
            <div class="bg-white rounded-2xl shadow-xs border border-slate-200 p-8">
                <h1 class="text-xl font-bold text-slate-900 mb-1">Edit Inventaris Barang</h1>
                <p class="text-xs text-slate-500 mb-6">Ubah data fasilitas atau sarana sekolah.</p>
                
                <form action="{{ route('items.update', $item->id) }}" method="POST" class="space-y-5">
                    @csrf
                    @method('PUT')
                    
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-2">Nama Barang</label>
                        <input type="text" name="nama_barang" value="{{ $item->nama_barang }}" class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-hidden focus:border-blue-500 transition" required>
                    </div>
                    
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-2">Kategori Barang</label>
                        <select name="category_id" class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-hidden focus:border-blue-500 transition" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ $item->category_id == $category->id ? 'selected' : '' }}>
                                    {{ $category->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-2">Stok / Jumlah</label>
                            <input type="number" name="stock" value="{{ $item->stock }}" class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-hidden focus:border-blue-500 transition" required>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-2">Kondisi Barang</label>
                            <select name="condition" class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-hidden focus:border-blue-500 transition" required>
                                <option value="Baik" {{ $item->condition == 'Baik' ? 'selected' : '' }}>Baik</option>
                                <option value="Rusak Ringan" {{ $item->condition == 'Rusak Ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                                <option value="Rusak Berat" {{ $item->condition == 'Rusak Berat' ? 'selected' : '' }}>Rusak Berat</option>
                            </select>
                        </div>
                    </div>
                    
                    <button type="submit" class="w-full bg-amber-500 hover:bg-amber-600 text-white font-semibold py-2.5 rounded-xl text-sm transition shadow-md shadow-amber-100">
                        Perbarui Data Barang
                    </button>
                </form>
            </div>
        </div>
    </main>
</body>
</html>