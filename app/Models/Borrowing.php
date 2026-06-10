<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Borrowing extends Model
{
    protected $fillable = [
        'item_id',
        'borrower_id',
        'tanggal_pinjam',
        'tanggal_kembali',
        'status'
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function borrower()
    {
        return $this->belongsTo(Borrower::class);
    }
}