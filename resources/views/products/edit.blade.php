<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk - Raps Gallery</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50 font-sans p-6 md:p-12">

    <div class="max-w-3xl mx-auto">
        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center text-blue-600 hover:text-blue-800 mb-8 transition font-bold group">
            <i class="fa-solid fa-arrow-left mr-2 group-hover:-translate-x-1 transition"></i> Kembali ke Dashboard
        </a>

        <div class="bg-white rounded-[2.5rem] shadow-xl shadow-gray-200/50 p-8 md:p-12 border border-gray-100">
            <header class="mb-10">
                <h1 class="text-3xl font-black text-gray-900 uppercase tracking-tight">Edit Produk</h1>
                <p class="text-gray-500">Perbarui informasi untuk produk <span class="text-blue-600 font-bold">#{{ $product->id }}</span></p>
            </header>

            <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')
                
                <div>
                    <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Nama Produk</label>
                    <input type="text" name="nama_produk" value="{{ $product->nama_produk }}" 
                           class="w-full px-6 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-blue-500 outline-none transition font-bold text-gray-700" required>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Harga (Rp)</label>
                        <input type="number" name="harga" value="{{ number_format($product->harga, 0, '', '') }}" 
                               class="w-full px-6 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-blue-500 outline-none transition font-bold text-blue-600" required>
                    </div>
                    <div>
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Stok Unit</label>
                        <input type="number" name="stok" value="{{ $product->stok }}" 
                               class="w-full px-6 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-blue-500 outline-none transition font-bold text-gray-700" required>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Deskripsi Produk</label>
                    <textarea name="deskripsi" rows="4" 
                              class="w-full px-6 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-blue-500 outline-none transition font-medium text-gray-600 italic" required>{{ $product->deskripsi }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Foto Produk</label>
                    <div class="flex items-center gap-6 p-6 bg-gray-50 rounded-[2rem] border border-dashed border-gray-200">
                        <img src="{{ asset('storage/' . $product->foto) }}" class="w-24 h-24 object-cover rounded-2xl shadow-md border-2 border-white">
                        <div class="flex-1">
                            <p class="text-xs text-gray-400 mb-2 font-medium">Pilih file baru jika ingin mengganti foto saat ini.</p>
                            <input type="file" name="foto" class="text-xs file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition">
                        </div>
                    </div>
                </div>

                <div class="pt-6">
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-black py-5 rounded-[2rem] shadow-xl shadow-blue-100 transition-all transform hover:-translate-y-1 uppercase tracking-widest text-sm">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>