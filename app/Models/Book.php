<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;
protected $fillable = [
    'judul', 
    'kategori',                
    'pengarang', 
    'stok',
    'foto',
    'file_buku',
    'file_type'
];

    protected $casts = [
        'stok' => 'integer',
    ];

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}