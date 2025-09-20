<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Peminjaman;

class PeminjamanController extends Controller
{
    // tampilkan semua buku
    public function index()
    {
        $peminjaman = Peminjaman::paginate();
        return view('peminjaman.index', compact('peminjaman'));
    }

    // form tambah buku
    public function create()
    {
        return view('peminjaman.create');
    }

    // simpan data buku
    public function store(Request $request) 
    {
        $request->validate([
            'nopinjam' => 'required|string',
            'noanggota' => 'required|string',
            'nama' => 'required|string|max:200',
            'kodebuku' => 'required|string',
            'judul' => 'required|string|max:200',
            'tanggalpeminjaman' => 'required|date',
        ]);

        Peminjaman::create($request->all());

        return redirect()->route('peminjaman.index')
                         ->with('success', 'Transaksi Peminjaman Buk berhasil ditambahkan!');
    }
    public function show(Peminjaman $peminjaman)
    {
        return view('peminjaman.show', compact('peminjaman'));
    }

    /**
     * Bagian Untuk Mengedit Transaksi Buku
     */
    public function edit(Peminjaman $peminjaman)
    {
        return view('peminjaman.edit', compact('peminjaman'));
    }

    /**
     * Bagian MengUpdate Transaksi Peminjaman
     */
    public function update(Request $request, Peminjaman $peminjaman)
    {
        $request->validate([
            'nopinjam' => 'required|string',
            'noanggota' => 'required|string',
            'nama' => 'required|string|max:200',
            'kodebuku' => 'required|string ',
            'judul' => 'required|string|max:200',
            'tanggalpeminjaman' => 'required|date',
        ]);

        $peminjaman->update($request->all());
        return redirect()->route('peminjaman.index')
                         ->with('success', 'Transaksi Pemijaman Buku berhasil diperbarui.');
    }

    /**
     *Bagian Menghapus Transaksi Peminjaman BUKU
     */
    public function destroy(Peminjaman $peminjaman)
    {
        $peminjaman->delete();
        return redirect()->route('peminjaman.index')
                         ->with('success', 'Transaksi Buku berhasil dihapus.');
    }
}
