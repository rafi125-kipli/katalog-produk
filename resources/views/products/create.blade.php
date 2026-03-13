<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk Baru</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50 p-6 md:p-12">

    <div class="max-w-3xl mx-auto">
        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center text-blue-600 hover:text-blue-800 mb-6 transition">
            <i class="fa-solid fa-arrow-left mr-2"></i> Kembali ke Dashboard
        </a>

        <div class="bg-white rounded-3xl shadow-xl p-8 md:p-12 border border-gray-100">
            <h1 class="text-3xl font-extrabold text-gray-800 mb-2">Tambah Produk</h1>
            <p class="text-gray-500 mb-10">Masukkan detail produk katalog baru Anda.</p>

            <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Nama Produk</label>
                    <input type="text" name="nama_produk" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition" placeholder="Contoh: Kamera Canon EOS" required>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Harga (Rp)</label>
                        <input type="number" name="harga" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition" placeholder="500000" required>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Stok Barang</label>
                        <input type="number" name="stok" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition" placeholder="10" required>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Deskripsi Produk</label>
                    <textarea name="deskripsi" rows="4" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition" placeholder="Jelaskan keunggulan produk ini..." required></textarea>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Foto Produk</label>
                    <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-200 border-dashed rounded-2xl hover:border-blue-400 transition cursor-pointer bg-gray-50">
                        <div class="space-y-1 text-center">
                            <i class="fa-solid fa-image text-gray-400 text-3xl mb-3"></i>
                            <div class="flex text-sm text-gray-600">
                                <input type="file" name="foto" class="outline-none" required>
                            </div>
                            <p class="text-xs text-gray-400 font-medium mt-2 italic">PNG, JPG, JPEG up to 2MB</p>
                        </div>
                    </div>
                </div>

                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-2xl shadow-lg shadow-blue-100 transition transform hover:-translate-y-1">
                    Simpan Produk ke Katalog
                </button>
            </form>
        </div>
    </div>

</body>
</html>