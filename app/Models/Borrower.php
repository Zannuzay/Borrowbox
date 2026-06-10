<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Borrower extends Model
{
    protected $fillable = [
        'nama',
        'kelas',
        'no_hp'
    ];

    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }
}