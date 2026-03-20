<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Pengaduan extends Model
{
    use HasFactory;
    protected $fillable = ['pelapor_id', 'judul', 'deskripsi', 'status'];
    public function pelapor() { return $this->belongsTo(User::class, 'pelapor_id'); }
}