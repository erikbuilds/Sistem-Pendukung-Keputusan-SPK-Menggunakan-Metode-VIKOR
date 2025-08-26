<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kriteria extends Model
{
    use HasFactory;

    protected $fillable = ['nama', 'jenis', 'bobot'];

    public function nilai()
    {
        return $this->hasMany(NilaiAlternatif::class);
    }
    public function opsi()
    {
        return $this->hasMany(OpsiKriteria::class);
    }
}
