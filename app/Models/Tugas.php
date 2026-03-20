<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Tugas extends Model
{
    use HasFactory;
    protected $fillable = ['materi_id', 'judul', 'deskripsi', 'deadline'];
    protected $casts = ['deadline' => 'datetime'];
    public function materi() { return $this->belongsTo(Materi::class); }
    public function pengumpulanTugas() { return $this->hasMany(PengumpulanTugas::class); }
}