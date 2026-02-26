<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Book;
use App\Models\User;
use Illuminate\Http\Request;
use PDF;

class ExportController extends Controller
{
    public function __construct() {
        if(session('role') !== 'admin') abort(403);
    }

    // Export Transaksi ke PDF
    public function exportTransactionsPDF() {
        $transactions = Transaction::with(['user', 'book'])
                                    ->latest()
                                    ->get();
        
        $pdf = PDF::loadView('admin.exports.transactions-pdf', compact('transactions'));
        return $pdf->download('laporan-transaksi-' . date('Y-m-d') . '.pdf');
    }

    // Export Buku ke Excel
    public function exportBooksExcel() {
        $books = Book::all();
        
        // Simple CSV export (tanpa package tambahan)
        $csv = "ID,Judul,Pengarang,Stok,Created At\n";
        foreach($books as $book) {
            $csv .= "{$book->id},{$book->judul},{$book->pengarang},{$book->stok},{$book->created_at}\n";
        }
        
        return response($csv)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="data-buku-' . date('Y-m-d') . '.csv"');
    }

    // Export Anggota ke Excel
    public function exportMembersExcel() {
        $members = User::where('role', 'siswa')->get();
        
        $csv = "ID,Username,Status,Registered At\n";
        foreach($members as $m) {
            $status = $m->status_anggota ? 'Aktif' : 'Non-Aktif';
            $csv .= "{$m->id},{$m->username},{$status},{$m->created_at}\n";
        }
        
        return response($csv)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="data-anggota-' . date('Y-m-d') . '.csv"');
    }
}