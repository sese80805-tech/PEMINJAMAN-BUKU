<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\User;
use App\Models\Transaction;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function __construct() {
        if(session('role') !== 'admin') abort(403);
    }

    // ================= DASHBOARD UTAMA =================
    public function dashboard() {
        $stats = [
            'total_transaksi' => Transaction::count(),
            'sedang_dipinjam' => Transaction::where('status', 'dipinjam')->count(),
            'terlambat' => Transaction::where('status', 'dipinjam')
                         ->where('tanggal_jatuh_tempo', '<', now())->count(),
            'total_buku' => Book::sum('stok'),
            'total_anggota' => User::where('role', 'siswa')->count(),
        ];
        
        $recentTransactions = Transaction::with(['user', 'book'])->latest()->limit(5)->get();
        
        return view('admin.dashboard', compact('stats', 'recentTransactions'));
    }

    // ================= HALAMAN KELOLA BUKU =================
    public function booksIndex() {
        $books = Book::latest()->get();
        return view('admin.books.index', compact('books'));
    }

  public function storeBook(Request $request) {
    $validated = $request->validate([
        'judul' => 'required',
        'kategori' => 'required',
        'pengarang' => 'required',
        'stok' => 'required|integer',
        'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'file_buku' => 'nullable|file|mimes:pdf,epub|max:10240'
    ]);

        // Handle Upload Foto
        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $fotoName = time() . '_foto_' . $foto->getClientOriginalName();
            $foto->move(public_path('storage/books'), $fotoName);
            $validated['foto'] = 'storage/books/' . $fotoName;
        }

        // Handle Upload File Buku
        if ($request->hasFile('file_buku')) {
            $file = $request->file('file_buku');
            $fileName = time() . '_book_' . $file->getClientOriginalName();
            $file->move(public_path('storage/books'), $fileName);
            $validated['file_buku'] = 'storage/books/' . $fileName;
            $validated['file_type'] = $file->getClientOriginalExtension();
        }

          Book::create($validated);
    return back()->with('success', 'Buku berhasil ditambahkan!');
}

    public function updateBook(Request $request, $id) {
        $book = Book::findOrFail($id);
        
        $validated = $request->validate([
            'judul' => 'required', 
            'pengarang' => 'required', 
            'stok' => 'required|integer',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'file_buku' => 'nullable|file|mimes:pdf,epub|max:10240'
        ]);

        // Handle Upload Foto Baru
        if ($request->hasFile('foto')) {
            if ($book->foto && file_exists(public_path($book->foto))) {
                unlink(public_path($book->foto));
            }
            $foto = $request->file('foto');
            $fotoName = time() . '_foto_' . $foto->getClientOriginalName();
            $foto->move(public_path('storage/books'), $fotoName);
            $validated['foto'] = 'storage/books/' . $fotoName;
        }

        // Handle Upload File Buku Baru
        if ($request->hasFile('file_buku')) {
            if ($book->file_buku && file_exists(public_path($book->file_buku))) {
                unlink(public_path($book->file_buku));
            }
            $file = $request->file('file_buku');
            $fileName = time() . '_book_' . $file->getClientOriginalName();
            $file->move(public_path('storage/books'), $fileName);
            $validated['file_buku'] = 'storage/books/' . $fileName;
            $validated['file_type'] = $file->getClientOriginalExtension();
        }

        $book->update($validated);
        return back()->with('success', 'Buku berhasil diupdate!');
    }

    public function deleteBook($id) {
        $book = Book::findOrFail($id);
        
        // Hapus foto jika ada
        if ($book->foto && file_exists(public_path($book->foto))) {
            unlink(public_path($book->foto));
        }
        
        // Hapus file buku jika ada
        if ($book->file_buku && file_exists(public_path($book->file_buku))) {
            unlink(public_path($book->file_buku));
        }
        
        $book->delete();
        return back()->with('success', 'Buku berhasil dihapus!');
    }

    // ================= HALAMAN KELOLA ANGGOTA =================
    public function membersIndex() {
        $members = User::where('role', 'siswa')->latest()->get();
        return view('admin.members.index', compact('members'));
    }

    public function toggleMemberStatus($id) {
        $user = User::findOrFail($id);
        $user->status_anggota = !$user->status_anggota;
        $user->save();
        return back()->with('success', 'Status anggota berhasil diubah!');
    }

    public function deleteMember($id) {
        $user = User::findOrFail($id);
        $activeTransaction = Transaction::where('user_id', $id)
                                        ->where('status', 'dipinjam')
                                        ->exists();
        if($activeTransaction) {
            return back()->with('error', 'Tidak dapat menghapus anggota yang masih memiliki pinjaman aktif!');
        }
        $user->delete();
        return back()->with('success', 'Anggota berhasil dihapus!');
    }

    // ================= HALAMAN MONITORING TRANSAKSI =================
    public function transactionsIndex() {
        $transactions = Transaction::with(['user', 'book'])->latest()->get();
        $stats = [
            'total' => Transaction::count(),
            'dipinjam' => Transaction::where('status', 'dipinjam')->count(),
            'kembali' => Transaction::where('status', 'kembali')->count(),
            'terlambat' => Transaction::where('status', 'dipinjam')
                         ->where('tanggal_jatuh_tempo', '<', now())->count(),
        ];
        $members = User::where('role', 'siswa')->get();
        $books = Book::all();
        return view('admin.transactions.index', compact('transactions', 'stats', 'members', 'books'));
    }

    public function createTransaction(Request $request) {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'book_id' => 'required|exists:books,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_jatuh_tempo' => 'required|date|after:tanggal_pinjam'
        ]);

        $book = Book::find($request->book_id);
        if ($book && $book->stok > 0) {
            $book->decrement('stok');
            Transaction::create([
                'user_id' => $request->user_id,
                'book_id' => $book->id,
                'tanggal_pinjam' => $request->tanggal_pinjam,
                'tanggal_jatuh_tempo' => $request->tanggal_jatuh_tempo,
                'status' => 'dipinjam'
            ]);
            return back()->with('success', 'Transaksi berhasil dibuat!');
        }
        return back()->with('error', 'Stok buku tidak mencukupi!');
    }

    public function adminReturnBook($id) {
        $trans = Transaction::findOrFail($id);
        if ($trans->status == 'dipinjam') {
            $trans->update(['status' => 'kembali', 'tanggal_kembali' => now()]);
            $trans->book->increment('stok');
            return back()->with('success', 'Buku berhasil dikembalikan!');
        }
        return back()->with('error', 'Transaksi tidak valid!');
    }
}