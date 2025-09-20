<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use Illuminate\Support\Facades\Storage;
use Symfony\Contracts\Service\Attribute\Required;

class BukuController extends Controller
{
    public function index()
    {
        $buku = Buku::paginate();
        return view('buku.index', compact('buku'));
    }

    public function create()
    {
        return view('buku.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'kodebuku' => 'required|string|unique:buku',
            'judul' => 'required|string|max:200',
            'penerbit' => 'required|string|max:200',
            'stok' => 'required|integer',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);
        
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/buku'), $imageName);
            $imagePath = 'uploads/buku/' . $imageName;
        }
        
        // Kode yang hilang: Menyimpan data ke database
        Buku::create([
            'kodebuku' => $validatedData['kodebuku'],
            'judul' => $validatedData['judul'],
            'penerbit' => $validatedData['penerbit'],
            'stok' => $validatedData['stok'],
            'image' => $imagePath,
        ]);
        
        return redirect()->route('buku.index')
                         ->with('success', 'Buku berhasil ditambahkan!');
    }

    public function show(Buku $buku)
    {
        return view('buku.show', compact('buku'));
    }

    public function edit(Buku $buku)
    {
        return view('buku.edit', compact('buku'));
    }

    public function update(Request $request, Buku $buku)
    {
        $validatedData = $request->validate([
            'kodebuku' => 'required|string',
            'judul' => 'required|string|max:200',
            'penerbit' => 'required|string|max:200',
            'stok' => 'required|integer',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        $imagePath = $buku->image;
        
        if ($request->hasFile('image')) {
            if ($buku->image && file_exists(public_path($buku->image))) {
                unlink(public_path($buku->image));
            }
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/buku'), $imageName);
            $imagePath = 'uploads/buku/' . $imageName;
        }

        // Kode yang hilang: Memperbarui data di database
        $buku->update([
            'kodebuku' => $validatedData['kodebuku'],
            'judul' => $validatedData['judul'],
            'penerbit' => $validatedData['penerbit'],
            'stok' => $validatedData['stok'],
            'image' => $imagePath,
        ]);

        return redirect()->route('buku.index')
                         ->with('success', 'Buku berhasil diperbarui.');
    }

    public function destroy(Buku $buku)
    {
        if ($buku->image && file_exists(public_path($buku->image))) {
            unlink(public_path($buku->image));
        }

        $buku->delete();
        return redirect()->route('buku.index')
                         ->with('success', 'Buku berhasil dihapus.');
    }
}