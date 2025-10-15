<?php

namespace App\Http\Controllers;

use App\Models\book;
use App\Models\pinjamBuku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class anggotaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $books = book::all();
        return view('anggota.index', compact('books'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $loans = pinjamBuku::all();
        return view('anggota.create', compact('loans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // try {
            //code...

            $request->validate([
                'book_id' => 'required|exists:books,id',
                'tanggal_kembali' => 'required|date|after_or_equal::tanggal_pinjam',

            ]);

            $book = book::find($request->input('book_id'));
            //kita akan mencari buku dengan id yang di pilih oleh user dan di masukan ke dalam $book
        
            if ($book->Jumlah_stok == 0 || $book->status == 0) {
                
                return back()->with('error', 'Buku tidak tersedia untuk dipinjam.');
            }

            //jika buku tersedia maka akan menjalankan perintah berikut

            $book->decrement('jumlah_stok');
            //mengurangi jumlah stock buku

            pinjamBuku::create([
                'user_id' => Auth::id(),
                'book_id' => $request->input('book_id'),
                'tanggal_pinjam' => now(),
                'tanggal_kembali' => $request->tanggal_kembali,
                'status' => 'borrowed',
            ]);




            // Update status buku hanya jika stok habis
            if ($book->Jumlah_stok <= 1) {
                $book->update([
                    'status' => false,
                    'loan_status' => 'borrowed',
                ]);
            } else {
                $book->update([
                    'loan_status' => 'borrowed', // Buku tetap bisa dipinjam tapi statusnya tidak berubah jadi tidak tersedia
                ]);
            }




            return redirect()->back()->with('success', 'Buku berhasil dipinjam.');
        
    }





    public function kembalikanBuku(pinjamBuku $pinjam)
    {
        DB::beginTransaction();

        try {
            // Update status peminjaman
            $pinjam->status = 'available';
            $pinjam->tanggal_kembali = now();
            $pinjam->save();

            // Tambah stok buku
            $book = book::findOrFail($pinjam->book_id);
            $book->jumlah_stok += 1;
            $book->status = true; // Set status to true (Tersedia)
            $book->loan_status = 'available';
            $book->save();

            $pinjam->delete();

            DB::commit();

            return redirect()->back()->with('success', 'Buku berhasil dikembalikan');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Terjadi kesalahan saat mengembalikan buku');
        }
    }



    public function perpanjangTanggal(Request $request, pinjamBuku $pinjam)
    {
        $request->validate([
            'tanggal_kembali' => 'required|date|after:' . $pinjam->tanggal_kembali,
        ]);

        $pinjam->update([
            'tanggal_kembali' => $request->input('tanggal_kembali'),
        ]);

        return redirect()->back()->with('success', 'Tanggal pengembalian berhasil diperpanjang.');
    }

    public function kembalikanPaksa($id)
    {
        $pinjam = pinjamBuku::findOrFail($id);

        // Lakukan logika pengembalian paksa
        DB::beginTransaction();

        try {
            // Update status peminjaman
            $pinjam->status = 'returned';
            $pinjam->tanggal_kembali = now();
            $pinjam->save();

            // Tambah stok buku
            $book = book::findOrFail($pinjam->book_id);
            $book->increment('Jumlah_stok');
            $book->status = true; // Set status buku menjadi tersedia lagi
            $book->save();

            // Hapus data pinjaman
            $pinjam->delete();

            DB::commit();

            return redirect()->back()->with('success', 'Buku berhasil dikembalikan secara paksa.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan saat mengembalikan buku.');
        }
    }


    public function loanHistory()
    {
        $books = book::all();
        $pinjamBukus = pinjamBuku::all();
        return view('admin.loanHistory', compact('books', 'pinjamBukus'));
    }



    public function show(string $id) {}


    public function edit(string $id) {}


    public function update(Request $request, string $id) {}


    public function destroy(string $id) {}
}
