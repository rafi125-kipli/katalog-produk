<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Raps Gallery</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50 font-sans">

    <div class="flex min-h-screen">
        <aside class="w-64 bg-blue-700 text-white flex flex-col shadow-xl sticky top-0 h-screen">
            <div class="p-8 text-center border-b border-blue-600">
                <h1 class="text-2xl font-bold tracking-widest uppercase italic">Raps<span class="text-blue-300">Admin</span></h1>
            </div>
            <nav class="flex-1 p-4 space-y-2">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 bg-blue-800 rounded-xl transition shadow-inner">
                    <i class="fa-solid fa-box"></i> Kelola Produk
                </a>
                <a href="{{ route('products.index') }}" class="flex items-center gap-3 px-4 py-3 hover:bg-blue-600 rounded-xl transition">
                    <i class="fa-solid fa-house"></i> Lihat Katalog
                </a>
                
                <div class="pt-10 mt-10 border-t border-blue-600">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="w-full flex items-center gap-3 px-4 py-3 text-red-200 hover:text-white hover:bg-red-500/50 rounded-xl transition">
                            <i class="fa-solid fa-right-from-bracket"></i> Logout
                        </button>
                    </form>
                </div>
            </nav>
        </aside>

        <main class="flex-1 p-10">
            @if(session('success'))
                <div class="mb-6 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 rounded-r-xl shadow-sm flex justify-between items-center">
                    <span><i class="fa-solid fa-circle-check mr-2"></i> {{ session('success') }}</span>
                    <button onclick="this.parentElement.remove()" class="text-green-900 font-bold">&times;</button>
                </div>
            @endif

            <header class="flex justify-between items-center mb-10">
                <div>
                    <h2 class="text-3xl font-black text-gray-800 uppercase tracking-tight">Kelola Produk</h2>
                    <p class="text-gray-500 italic">Total: <span class="font-bold text-blue-600">{{ $products->count() }}</span> produk dalam katalog.</p>
                </div>
                <div class="flex items-center gap-4">
                    <div class="text-right hidden md:block">
                        <p class="text-xs text-gray-400 font-bold uppercase">Administrator</p>
                        <p class="text-sm font-bold text-gray-700">{{ auth()->user()->name }}</p>
                    </div>
                    <a href="{{ route('products.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-2xl shadow-lg shadow-blue-200 transition-all transform hover:-translate-y-1 flex items-center gap-2 font-bold">
                        <i class="fa-solid fa-plus text-xs"></i> Tambah Produk
                    </a>
                </div>
            </header>

            <div class="bg-white rounded-[2rem] shadow-xl shadow-gray-200/50 border border-gray-100 overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50/50 border-b border-gray-100">
                        <tr>
                            <th class="p-6 text-xs font-black text-gray-400 uppercase tracking-widest">Produk</th>
                            <th class="p-6 text-xs font-black text-gray-400 uppercase tracking-widest text-center">Harga</th>
                            <th class="p-6 text-xs font-black text-gray-400 uppercase tracking-widest text-center">Stok</th>
                            <th class="p-6 text-xs font-black text-gray-400 uppercase tracking-widest text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($products as $product)
                        <tr class="hover:bg-blue-50/40 transition duration-300">
                            <td class="p-6">
                                <div class="flex items-center gap-4">
                                    <div class="relative group">
                                        <img src="{{ asset('storage/' . $product->foto) }}" class="w-16 h-16 rounded-2xl object-cover border border-gray-100 shadow-sm transition group-hover:scale-105">
                                    </div>
                                    <div>
                                        <p class="font-black text-gray-800 text-lg leading-tight mb-1">{{ $product->nama_produk }}</p>
                                        <span class="text-[10px] bg-gray-100 px-2 py-0.5 rounded text-gray-400 font-mono uppercase">ID: #{{ str_pad($product->id, 5, '0', STR_PAD_LEFT) }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="p-6 text-center">
                                <span class="text-blue-600 font-black text-lg">
                                    Rp {{ number_format($product->harga, 0, ',', '.') }}
                                </span>
                            </td>
                            <td class="p-6 text-center">
                                <span class="bg-blue-50 px-4 py-1.5 rounded-full text-xs font-black text-blue-600 border border-blue-100">
                                    {{ $product->stok }} <span class="text-[10px] opacity-60">UNIT</span>
                                </span>
                            </td>
                            <td class="p-6">
                                <div class="flex justify-center gap-2">
                                    <a href="{{ route('products.edit', $product->id) }}" class="bg-amber-50 text-amber-600 h-10 w-10 flex items-center justify-center rounded-xl hover:bg-amber-500 hover:text-white transition-all shadow-sm">
                                        <i class="fa-solid fa-pen-to-square text-sm"></i>
                                    </a>
                                    
                                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Hapus produk ini secara permanen?')">
                                        @csrf 
                                        @method('DELETE')
                                        <button class="bg-red-50 text-red-500 h-10 w-10 flex items-center justify-center rounded-xl hover:bg-red-500 hover:text-white transition-all shadow-sm">
                                            <i class="fa-solid fa-trash text-sm"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="p-20 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mb-4">
                                        <i class="fa-solid fa-box-open text-3xl text-gray-200"></i>
                                    </div>
                                    <p class="text-gray-400 font-bold italic">Belum ada produk. Klik tombol 'Tambah Produk' untuk mulai.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </main>
    </div>

</body>
</html>