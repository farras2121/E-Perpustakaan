<?php

namespace App\Http\Controllers;

use App\Models\book;
use Illuminate\Http\Request;

class bookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $books = book::all();
        return view('books.index', compact('books'));
    }
    

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('books.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'Judul' => 'required|string|max:255',
            'Penulis' => 'required|string|max:255',
            'Kategori' => 'required|string',
            'status' => 'required|boolean', 
            'Tahun_terbit' => 'required|date',
            'Jumlah_stok' => 'required|integer',
            'Deskripsi' => 'required|string|max:1000',
        ]);
    
        // Simpan buku ke database
        $book = new Book();
        // $book->status = true;
        $book->judul = $validated['Judul'];
        $book->penulis = $validated['Penulis'];
        $book->kategori = $validated['Kategori'];
        $book->status = $validated['status']; 
        $book->tahun_terbit = $validated['Tahun_terbit'];
        $book->jumlah_stok = $validated['Jumlah_stok'];
        $book->deskripsi = $validated['Deskripsi'];
        $book->save();
    
        return redirect()->route('books.index')->with('success', 'Buku berhasil ditambahkan!');
    }
    


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
{
    $book = Book::findOrFail($id); // Cari buku berdasarkan ID
    return view('books.edit', compact('book')); // Kirim data buku ke view
}


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
{
    $book = Book::findOrFail($id);

    // Validasi data
    $validatedData = $request->validate([
        'Judul' => 'required|string|max:255',
        'Penulis' => 'required|string|max:255',
        'Kategori' => 'required|string',
        'Tahun_terbit' => 'required|date',
        'Jumlah_stok' => 'required|integer',
        'status' => 'required|boolean',
        'Deskripsi' => 'required|string',
    ]);

    // Logika tambahan: Atur status otomatis berdasarkan Jumlah_stok
    if ($validatedData['Jumlah_stok'] == 0) {
        $validatedData['status'] = 1; // Tidak Tersedia
    }

    // Perbarui data buku
    $book->update($validatedData);

    // Redirect dengan pesan sukses
    return redirect()->route('books.index')->with('success', 'Buku berhasil diperbarui.');
}

    
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $book = Book::findOrFail($id);
    $book->delete();

    return redirect()->route('books.index')->with('success', 'Buku berhasil dihapus');
    }
}
