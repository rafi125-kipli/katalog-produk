<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Produk - RAPS GALLERY</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-white font-sans text-gray-900">

    <nav class="flex items-center justify-between px-8 md:px-16 py-6 bg-white/80 backdrop-blur-md sticky top-0 z-50 border-b border-gray-50">
        <div class="flex items-center gap-2">
            <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center text-white shadow-lg shadow-blue-200">
                <i class="fa-solid fa-bag-shopping"></i>
            </div>
            <span class="text-xl font-black tracking-tight uppercase">Raps<span class="text-blue-600">Gallery</span></span>
        </div>
        
        <div class="hidden md:flex items-center gap-10 text-sm font-bold uppercase tracking-wider text-gray-500">
            <a href="#" class="text-blue-600">Home</a>
            <a href="#katalog" class="hover:text-blue-600 transition">Katalog</a>
            @guest
                <a href="{{ route('login') }}" class="hover:text-blue-600 transition">Login</a>
                <a href="{{ route('register') }}" class="bg-blue-600 text-white px-6 py-2.5 rounded-full hover:bg-blue-700 transition shadow-md shadow-blue-100">Daftar</a>
            @else
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="text-blue-600 underline decoration-2 underline-offset-4">Dashboard</a>
                @endif
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="text-red-500 hover:text-red-700 transition">Logout</button>
                </form>
            @endguest
        </div>
    </nav>

    <header class="relative px-8 md:px-16 py-16 md:py-28 flex flex-col md:flex-row items-center justify-between max-w-7xl mx-auto overflow-hidden">
        <div class="md:w-1/2 z-10 space-y-8 text-center md:text-left">
            <span class="bg-blue-100 text-blue-700 px-4 py-2 rounded-full text-xs font-bold uppercase tracking-widest">Premium Quality</span>
            <h1 class="text-5xl md:text-7xl font-black leading-[1.1] text-gray-900">
                Temukan Produk <br> <span class="text-blue-600 italic">Impian Anda</span>
            </h1>
            <p class="text-gray-500 text-lg max-w-md mx-auto md:mx-0 leading-relaxed">
                Jelajahi berbagai pilihan produk terbaik dengan kualitas terjamin. Mulai kelola katalog Anda atau temukan barang favorit hari ini.
            </p>
            <div class="pt-4">
                <a href="#katalog" class="bg-gray-900 text-white px-10 py-4 rounded-2xl font-bold hover:bg-blue-600 transition-all shadow-xl flex items-center justify-center md:justify-start gap-3 w-fit mx-auto md:mx-0">
                    Mulai Belanja <i class="fa-solid fa-chevron-right text-xs"></i>
                </a>
            </div>
        </div>

        <div class="md:w-1/2 mt-16 md:mt-0 relative flex justify-center">
            <div class="absolute -top-10 -right-10 w-64 h-64 bg-blue-100 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-pulse"></div>
            <div class="absolute -bottom-10 -left-10 w-64 h-64 bg-purple-100 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-pulse delay-700"></div>
            
            <img src="https://img.freepik.com/free-vector/modern-home-office-concept-design_23-2148473215.jpg" 
                 alt="Illustration" class="relative w-full max-w-lg drop-shadow-2xl">
        </div>
    </header>

    <section id="katalog" class="px-8 md:px-16 py-24 bg-gray-50 rounded-[3rem] md:rounded-[5rem]">
        <div class="max-w-7xl mx-auto">
            <div class="flex flex-col md:flex-row justify-between items-center mb-16 gap-6">
                <div class="text-center md:text-left">
                    <h2 class="text-4xl font-black text-gray-900 mb-3">Katalog Produk</h2>
                    <p class="text-gray-500 font-medium italic">Menampilkan koleksi terbaik dari <span class="text-blue-600">Raps Gallery</span></p>
                </div>
                <div class="flex gap-4">
                    <button class="bg-white border border-gray-200 px-6 py-2 rounded-xl text-sm font-bold shadow-sm hover:border-blue-500">Terbaru</button>
                    <button class="bg-white border border-gray-200 px-6 py-2 rounded-xl text-sm font-bold shadow-sm hover:border-blue-500 text-gray-400">Terlaris</button>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10">
                @forelse($products as $product)
                <div class="group bg-white rounded-[2rem] p-4 shadow-sm hover:shadow-2xl hover:-translate-y-2 transition-all duration-500 border border-gray-100">
                    <div class="relative overflow-hidden rounded-[1.5rem] mb-6 aspect-square">
                        <img src="{{ asset('storage/' . $product->foto) }}" alt="{{ $product->nama_produk }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                        <div class="absolute top-4 right-4 bg-white/90 backdrop-blur px-3 py-1 rounded-full text-[10px] font-black uppercase text-blue-600 shadow-sm">
                            Stok: {{ $product->stok }}
                        </div>
                    </div>
                    <div class="px-2">
                        <h3 class="font-black text-gray-800 text-xl mb-2 group-hover:text-blue-600 transition">{{ $product->nama_produk }}</h3>
                        <p class="text-blue-600 font-black text-2xl mb-4">
                            Rp {{ number_format($product->harga, 0, ',', '.') }}
                        </p>
                        
                        <div class="flex items-center justify-between pt-4 border-t border-gray-50">
                            <a href="{{ route('products.show', $product->id) }}" class="flex-1 text-center bg-gray-900 text-white py-3 rounded-xl font-bold text-sm hover:bg-blue-600 transition shadow-lg shadow-gray-200 hover:shadow-blue-200">
                                <i class="fa-solid fa-magnifying-glass mr-2 text-xs"></i> Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-span-full py-20 text-center flex flex-col items-center">
                    <div class="w-32 h-32 bg-gray-100 rounded-full flex items-center justify-center mb-6">
                        <i class="fa-solid fa-box-open text-4xl text-gray-300"></i>
                    </div>
                    <p class="text-gray-400 font-bold text-xl italic">Wah, belum ada produk yang dipajang nih...</p>
                    <p class="text-gray-300 text-sm mt-2 font-medium">Hubungi Admin untuk mengisi katalog.</p>
                </div>
                @endforelse
            </div>
        </div>
    </section>

    <footer class="py-16 text-center">
        <div class="flex items-center justify-center gap-2 mb-6 opacity-50">
            <div class="w-6 h-6 bg-gray-800 rounded-lg flex items-center justify-center text-white text-[10px]">
                <i class="fa-solid fa-bag-shopping"></i>
            </div>
            <span class="text-sm font-black tracking-tight uppercase">RapsGallery</span>
        </div>
        <p class="text-gray-400 text-xs font-medium uppercase tracking-widest">
            Made with <i class="fa-solid fa-heart text-red-500 mx-1"></i> for UKK &copy; 2026
        </p>
    </footer>

</body>
</html>