<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class StudentController extends Controller
{
    public function __construct() {
        if(session('role') !== 'siswa') abort(403);
    }

    /**
     * Dashboard Siswa
     */
    public function dashboard()
    {
        $user = User::find(session('user_id'));
        
        if (!$user || !$user->status_anggota) {
            return view('student.pending');
        }
        
        $books = Book::where('stok', '>', 0)->get();
        $myTransactions = Transaction::where('user_id', session('user_id'))
                                     ->with('book')
                                     ->latest()
                                     ->get();
        
        $borrowedCount = Transaction::where('user_id', session('user_id'))
                                    ->where('status', 'dipinjam')
                                    ->count();

        return view('student.dashboard', compact('books', 'myTransactions', 'borrowedCount'));
    }

    /**
     * Pinjam Buku
     */
    public function borrow(Request $request) 
    {
        $book = Book::find($request->book_id);
        
        if ($book && $book->stok > 0) {
            $book->decrement('stok');
            
            $tanggalPinjam = now();
            $tanggalKembali = now()->addDays(7);

            Transaction::create([
                'user_id' => session('user_id'),
                'book_id' => $book->id,
                'tanggal_pinjam' => $tanggalPinjam,
                'tanggal_jatuh_tempo' => $tanggalKembali,
                'status' => 'dipinjam'
            ]);
            
            return back()->with('success', 'Buku berhasil dipinjam! Jatuh tempo: ' . $tanggalKembali->format('d M Y'));
        }
        
        return back()->with('error', 'Gagal meminjam buku. Stok tidak mencukupi.');
    }

    /**
     * Kembalikan Buku
     */
    public function returnBook($id) {
        $trans = Transaction::find($id);
        
        if ($trans && $trans->status == 'dipinjam') {
            $trans->update([
                'status' => 'kembali', 
                'tanggal_kembali' => now()
            ]);
            $trans->book->increment('stok');
        }
        
        return back()->with('success', 'Buku berhasil dikembalikan!');
    }

    /**
     * ✅ Baca Buku (BARU)
     */
    public function readBook($bookId) {
        $book = Book::findOrFail($bookId);
        $userId = session('user_id');
        
        // Cek apakah siswa sudah meminjam buku ini
        $transaction = Transaction::where('user_id', $userId)
                                  ->where('book_id', $bookId)
                                  ->where('status', 'dipinjam')
                                  ->first();
        
        if (!$transaction) {
            return redirect('/student/dashboard')->with('error', 'Anda harus meminjam buku ini terlebih dahulu!');
        }
        
        // Cek apakah file buku ada
        if (!$book->file_buku || !file_exists(public_path($book->file_buku))) {
            return redirect('/student/dashboard')->with('error', 'File buku ini tidak tersedia untuk dibaca online.');
        }
        
        return view('student.read-book', compact('book', 'transaction'));
    }
}