<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Stambuk extends Model
{
    use HasFactory;

    protected $table = 'stambuks';

    protected $fillable = [
        'tahun',
        'kode',
    ];

    public function mahasiswas()
    {
        return $this->hasMany(Mahasiswa::class, 'stambuk_id');
    }
}
