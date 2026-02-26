<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Transaction extends Model
{
    protected $fillable = [
        'user_id', 
        'book_id', 
        'tanggal_pinjam', 
        'tanggal_jatuh_tempo', 
        'tanggal_kembali', 
        'status'
    ];

    protected $casts = [
        'tanggal_pinjam' => 'date',
        'tanggal_jatuh_tempo' => 'date',
        'tanggal_kembali' => 'date',
    ];

    public function user() { 
        return $this->belongsTo(User::class); 
    }
    
    public function book() { 
        return $this->belongsTo(Book::class); 
    }

    // ✅ Cek Apakah Terlambat
    public function isLate() {
        return $this->status == 'dipinjam' && 
               Carbon::parse($this->tanggal_jatuh_tempo)->isPast();
    }

    // ✅ Format Sisa Waktu - PERBAIKAN
    public function getRemainingTimeAttribute() {
        if (!$this->tanggal_jatuh_tempo) {
            return [
                'status' => 'info',
                'text' => 'Tidak ada data',
                'class' => 'info'
            ];
        }

        $now = Carbon::now();
        $dueDate = Carbon::parse($this->tanggal_jatuh_tempo);
        $diff = $now->diff($dueDate);
        
        if ($diff->invert) {
            // Sudah lewat (terlambat)
            return [
                'status' => 'late',
                'text' => 'Terlambat ' . $diff->d . ' hari',
                'class' => 'danger'
            ];
        } else {
            // Masih ada waktu
            if ($diff->d > 0) {
                return [
                    'status' => 'warning',
                    'text' => $diff->d . ' hari lagi',
                    'class' => 'warning'
                ];
            } elseif ($diff->h > 0) {
                return [
                    'status' => 'info',
                    'text' => $diff->h . ' jam lagi',
                    'class' => 'info'
                ];
            } else {
                return [
                    'status' => 'danger',
                    'text' => 'Hari ini!',
                    'class' => 'danger'
                ];
            }
        }
    }
}