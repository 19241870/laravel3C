<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Redirect;

class ProductController extends Controller
{
    public function index()
    {
        //Ini codingan untuk get atau ambil data dari model
        $products = Product::latest()->paginate(10);

        //Ini codingan akses ke view sambil bawa datanya dari model
        return view('tampilan.index', compact('products'));
    }

    public function create()
    {
        //Kodingan untuk akses ke view tampilan tambah produk
        return view('tampilan.tambahproduk');
    }

    public function store(Request $request): RedirectResponse
    {
        //Kodingan buat validasi
        $request->validate([ //Kodingan untuk menjalankan fungsi validasi
            'txtnama' => 'required',
            'txtdeskripsi' => 'required|min:5',
            'txtharga' => 'required|numeric',
            'txtstok' => 'required|numeric'
        ]);
        // Kodingan buat oper data ke model terus disimpan ke database
        Product::create([ //Kodingan buat manggil model product
          'title' => $request->txtnama, //Format buat simpan data ke database
          'description' => $request->txtdeskripsi,
          'price' => $request->txtharga,
          'stock' => $request->txtstok,
        ]);

        return redirect()->route('products.index');
    }

    public function edit(string $id)
    {
        //ini kodingan untuk menuju ke model buat ambil data berdasarkan id (primary key)
        $products = Product::FindOrFail($id);

        //ini kodingan menuju ke view bersama data yang telah didapat berdasarkan id (primary key)
        return view('tampilan.editproduk', compact('products'));
    }

    public function update(Request $request, $id): RedirectResponse
    {
        //Kodingan buat wajib ngisi nama, dll (validasi)
        $request->validate([ //Kodingan untuk menjalankan fungsi validasi
            'txtnama' => 'required',
            'txtdeskripsi' => 'required|min:5',
            'txtharga' => 'required|numeric',
            'txtstok' => 'required|numeric'
        ]);

        $products = Product::FindOrFail($id); //cari data dulu yang mau diupdate berdasarkan id

        // Kodingan buat meng-update atau simpan hasil update ke database
        $products->update([
          'title' => $request->txtnama, //Format buat simpan data ke database
          'description' => $request->txtdeskripsi,
          'price' => $request->txtharga,
          'stock' => $request->txtstok,
        ]);

        return redirect()->route('products.index');
    }

    public function destroy(string $id): RedirectResponse
    {
        $products = Product::FindOrFail($id);
        $products->delete();
        return redirect()->route('products.index'); 
    }
}
