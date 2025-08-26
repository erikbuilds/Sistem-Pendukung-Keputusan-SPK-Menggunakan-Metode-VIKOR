<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OpsiKriteria extends Model
{
    use HasFactory;
    protected $table = 'opsi_kriteria'; // penting kalau nama tabel bukan default
    protected $fillable = ['kriteria_id', 'label', 'skor'];

    public function kriteria()
    {
        return $this->belongsTo(Kriteria::class);
    }
}
