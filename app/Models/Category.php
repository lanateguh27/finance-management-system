<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    use HasFactory;

    // Menentukan kolom yang boleh diisi melalui mass assignment.
    protected $fillable = [
        'name',
        'type',
        'description',
    ];

    // Menghubungkan kategori dengan seluruh transaksi yang menggunakannya.
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}