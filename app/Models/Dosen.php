<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Dosen extends Model
{
    use HasFactory;

    protected $table = 'dosens';

    protected $fillable = [
        'nama',
        'nip',
        'email',
        'no_hp',
    ];

    public function mataKuliah()
    {
        return $this->hasMany(MataKuliah::class, 'dosen_id');
    }
}
