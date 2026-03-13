<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->nama_produk }} - Detail Produk</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50 font-sans">

    <nav class="bg-white border-b border-gray-100 px-8 py-4 flex justify-between items-center sticky top-0 z-50">
        <a href="{{ route('products.index') }}" class="flex items-center gap-2 text-gray-600 hover:text-blue-600 transition font-bold">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Katalog
        </a>
        <span class="text-sm text-gray-400 font-medium italic">Raps Gallery / {{ $product->nama_produk }}</span>
    </nav>

    <main class="max-w-6xl mx-auto p-6 md:p-12">
        <div class="flex flex-col md:flex-row gap-12 bg-white rounded-[2.5rem] shadow-xl shadow-gray-200/50 overflow-hidden border border-gray-100">
            
            <div class="md:w-1/2 bg-gray-100">
                <img src="{{ asset('storage/' . $product->foto) }}" alt="{{ $product->nama_produk }}" class="w-full h-full object-cover">
            </div>

            <div class="md:w-1/2 p-8 md:p-12 flex flex-col">
                <div class="mb-8">
                    <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest">Original Product</span>
                    <h1 class="text-4xl font-black text-gray-900 mt-4 mb-2">{{ $product->nama_produk }}</h1>
                    <p class="text-3xl font-bold text-blue-600 mb-6">Rp {{ number_format($product->harga, 0, ',', '.') }}</p>
                    
                    <div class="space-y-4 text-gray-500 leading-relaxed">
                        <p class="font-medium text-gray-800 uppercase text-xs tracking-wider">Deskripsi Produk:</p>
                        <p class="italic text-sm">"{{ $product->deskripsi }}"</p>
                    </div>

                    <div class="mt-8 pt-8 border-t border-gray-50 flex items-center gap-6">
                        <div class="text-center">
                            <p class="text-xs text-gray-400 font-bold uppercase tracking-tighter">Tersedia</p>
                            <p class="text-lg font-black text-gray-800">{{ $product->stok }} <span class="text-xs text-gray-400">Unit</span></p>
                        </div>
                        <div class="text-center">
                            <p class="text-xs text-gray-400 font-bold uppercase tracking-tighter">Pengunggah</p>
                            <p class="text-lg font-black text-blue-600">{{ $product->user->name }}</p>
                        </div>
                    </div>
                </div>

                <div class="mt-auto pt-8 border-t border-gray-100">
                    <h3 class="font-black text-gray-800 mb-6 flex items-center gap-2">
                        <i class="fa-solid fa-comments text-blue-600"></i> Diskusi Produk
                    </h3>

                    <div class="space-y-6 max-h-[400px] overflow-y-auto mb-6 pr-2 custom-scrollbar">
                        @forelse($product->comments as $comment)
                        <div class="space-y-3">
                            <div class="bg-gray-50 p-4 rounded-2xl border border-gray-100 group">
                                <div class="flex items-center justify-between mb-2">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center text-white text-[10px] font-bold">
                                            {{ substr($comment->user->name, 0, 1) }}
                                        </div>
                                        <span class="font-bold text-sm text-gray-800">{{ $comment->user->name }}</span>
                                    </div>
                                    
                                    <div class="flex items-center gap-3">
                                        <span class="text-[10px] text-gray-400 uppercase font-bold">{{ $comment->created_at->diffForHumans() }}</span>
                                        
                                        @if(auth()->check() && (auth()->user()->role === 'admin' || auth()->id() === $comment->user_id))
                                        <form action="{{ route('comments.destroy', $comment->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus komentar ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-gray-300 hover:text-red-500 transition-colors">
                                                <i class="fa-solid fa-trash-can text-xs"></i>
                                            </button>
                                        </form>
                                        @endif
                                    </div>
                                </div>
                                
                                <p class="text-sm text-gray-600 leading-relaxed italic ml-11">"{{ $comment->isi_komentar }}"</p>
                                
                                @if(auth()->check() && auth()->user()->role === 'admin' && !$comment->balasan_admin)
                                <form action="{{ route('comments.reply', $comment->id) }}" method="POST" class="mt-4 ml-11 flex gap-2">
                                    @csrf
                                    <input type="text" name="balasan_admin" placeholder="Balas komentar ini..." 
                                           class="flex-1 bg-white border border-gray-200 rounded-xl px-4 py-2 text-xs outline-none focus:ring-1 focus:ring-blue-400 italic" required>
                                    <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded-xl text-[10px] font-black uppercase hover:bg-blue-600 transition">
                                        Balas
                                    </button>
                                </form>
                                @endif
                            </div>

                            @if($comment->balasan_admin)
                            <div class="ml-11 p-4 bg-blue-50 rounded-2xl border-l-4 border-blue-500 relative">
                                <div class="flex items-center gap-2 mb-1">
                                    <i class="fa-solid fa-reply text-blue-600 text-[10px] scale-x-[-1]"></i>
                                    <span class="text-[10px] font-black text-blue-600 uppercase tracking-widest">Admin Reply</span>
                                </div>
                                <p class="text-sm text-gray-700 font-medium italic leading-relaxed">{{ $comment->balasan_admin }}</p>
                            </div>
                            @endif
                        </div>
                        @empty
                        <p class="text-center text-gray-400 text-sm italic py-4">Belum ada diskusi. Ayo mulai bertanya!</p>
                        @endforelse
                    </div>

                    @auth
                    <form action="{{ route('comments.store', $product->id) }}" method="POST" class="relative">
                        @csrf
                        <input type="text" name="isi_komentar" placeholder="Tanyakan sesuatu tentang produk ini..." 
                               class="w-full pl-6 pr-24 py-4 bg-gray-50 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-blue-500 outline-none transition text-sm shadow-inner italic" required>
                        <button type="submit" class="absolute right-2 top-2 bottom-2 bg-blue-600 text-white px-6 rounded-xl font-bold text-xs hover:bg-black transition uppercase tracking-widest">
                            Kirim
                        </button>
                    </form>
                    @else
                    <div class="bg-blue-50 p-4 rounded-2xl text-center border border-blue-100">
                        <p class="text-xs text-blue-600 font-bold uppercase tracking-tight">
                            Ingin bertanya? <a href="{{ route('login') }}" class="underline decoration-2">Login Sekarang</a>
                        </p>
                    </div>
                    @endauth
                </div>
            </div>
        </div>
    </main>

    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #E5E7EB; border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #3B82F6; }
    </style>

</html>
</body>