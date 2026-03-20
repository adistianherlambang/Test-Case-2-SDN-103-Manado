<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Pengumuman extends Model
{
    use HasFactory;
    protected $table = 'pengumumen';
    protected $fillable = ['judul', 'konten', 'target_role', 'kelas_id'];
    public function kelas() { return $this->belongsTo(Kelas::class); }
}