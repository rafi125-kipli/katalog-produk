<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Comment; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Menampilkan Katalog Produk untuk User & Guest
     */
    public function index()
    {
        $products = Product::with('user')->latest()->get();
        return view('products.index', compact('products'));
    }


    public function show(Product $product)
    {
        $product->load('user', 'comments.user');
        return view('products.show', compact('product'));
    }

    public function storeComment(Request $request, Product $product)
    {
        $request->validate([
            'isi_komentar' => 'required|string|max:500',
        ]);

        Comment::create([
            'product_id'   => $product->id,
            'user_id'      => Auth::id(),
            'isi_komentar' => $request->isi_komentar,
        ]);

        return back()->with('success', 'Komentar berhasil dikirim!');
    }

    public function replyComment(Request $request, Comment $comment)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'balasan_admin' => 'required|string|max:500',
        ]);

        $comment->update([
            'balasan_admin' => $request->balasan_admin,
        ]);

        return back()->with('success', 'Balasan admin berhasil dikirim!');
    }


    public function destroyComment(Comment $comment)
    {
        if (Auth::user()->role === 'admin' || Auth::id() === $comment->user_id) {
            $comment->delete();
            return back()->with('success', 'Komentar berhasil dihapus!');
        }

        abort(403, 'Anda tidak memiliki akses untuk menghapus komentar ini.');
    }

    public function adminDashboard()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Akses Terlarang.');
        }

        $products = Product::where('user_id', Auth::id())->latest()->get();
        return view('admin.dashboard', compact('products'));
    }

    public function create()
    {
        if (Auth::user()->role !== 'admin') { abort(403); }
        return view('products.create');
    }

    public function store(Request $request)
    {
        if (Auth::user()->role !== 'admin') { abort(403); }

        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'deskripsi'   => 'required',
            'harga'       => 'required|numeric',
            'stok'        => 'required|integer',
            'foto'        => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $path = $request->file('foto')->store('products', 'public');

        Product::create([
            'nama_produk' => $request->nama_produk,
            'deskripsi'   => $request->deskripsi,
            'harga'       => $request->harga,
            'stok'        => $request->stok,
            'foto'        => $path,
            'user_id'     => Auth::id(),
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function edit(Product $product)
    {
        if (Auth::user()->role !== 'admin') { abort(403); }
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        if (Auth::user()->role !== 'admin') { abort(403); }

        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'deskripsi'   => 'required',
            'harga'       => 'required|numeric',
            'stok'        => 'required|integer',
            'foto'        => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $product->nama_produk = $request->nama_produk;
        $product->deskripsi = $request->deskripsi;
        $product->harga = $request->harga;
        $product->stok = $request->stok;

        if ($request->hasFile('foto')) {
            if ($product->foto) {
                Storage::disk('public')->delete($product->foto);
            }
            $path = $request->file('foto')->store('products', 'public');
            $product->foto = $path;
        }

        $product->save();

        return redirect()->route('admin.dashboard')->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy(Product $product)
    {
        if (Auth::user()->role !== 'admin') { abort(403); }

        if ($product->foto) {
            Storage::disk('public')->delete($product->foto);
        }

        $product->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Produk telah dihapus.');
    }
}