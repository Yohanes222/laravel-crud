<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Pagination\Paginator;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(): View
    {
        $products = Product::latest()->paginate(10);
        // dd('$products');
        return view('products.index', compact('products'));
        
    }

    public function create(): View
    {
        return view('products.create');
    }

    //method untuk simpan data ke tabel database
    public function store(Request $request): RedirectResponse
    {
        //kode untuk validasi inputan
        $request->validate([
            'gambar' => 'required|image|mimes:jpeg,jpg,png|max:2048',
            'judul' => 'required|min:3',
            'deskripsi' => 'required|min:3',
            'harga' => 'required|numeric',
            'stok' => 'required|numeric'
        ]);
        //upload img
        $gambar = $request->file('gambar');
        $gambar->storeAs('products', $gambar->hashName());

        //kirimkan data input ke db

        Product::create([
            'gambar' => $gambar->hashName(),
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'harga' => $request->harga,
            'stok' => $request->stok
        ]);
        return redirect()->route('products.index')->with(['success' => 'Data berhasil di tambah']);
    }

    public function show(string $id): View
    {
        //ambil id produk
        $product = Product::findOrFail($id);
        //render view
        return view('products.show', compact('product'));
    }

    //buat method untuk view data yang mau di ubah
    public function edit(string $id): View
    {
        $product = Product::findOrFail($id);
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $request->validate([
            'gambar' => 'required|image|mimes:jpeg,jpg,png|max:2048',
            'judul' => 'required|min:3',
            'deskripsi' => 'required|min:3',
            'harga' => 'required|numeric',
            'stok' => 'required|numeric'
        ]);
        //get data by id product
        $product = Product::findOrFail($id);
        //logic if
        if ($request->hasFile('gambar')) {
            //hapus gambar yg lama
            Storage::delete('products/' . $product->image);

            //gantikan dengan yang baru
            $gambar = $request->file('gambar');
            $gambar->storeAs('products', $gambar->hashName());

            //ubah data 
            $product->update([
                'gambar' => $gambar->hashName(),
                'judul' => $request->judul,
                'deskripsi' => $request->deskripsi,
                'harga' => $request->harga,
                'stok' => $request->stok
            ]);
        }else {
             $product->update([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'harga' => $request->harga,
            'stok' => $request->stok
        ]);
        }
        return redirect()->route('products.index')->with(['success' => 'Data berhasil Diubah']);
    }

    public function destroy($id): RedirectResponse{
        //ambil id
        $product = Product::findOrFail($id);
        //hapus gambar yg lama
        Storage::delete('products/' . $product->image);

        //hapus produtct
        $product->delete();
        return redirect()->route('products.index')->with(['success' => 'Data berhasil dihapus']);
    }
}
