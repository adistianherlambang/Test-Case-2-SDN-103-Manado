<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Siswa extends Model
{
    use HasFactory;
    protected $fillable = ['user_id', 'nis', 'nisn', 'kelas_id', 'alamat'];
    public function user() { return $this->belongsTo(User::class); }
    public function kelas() { return $this->belongsTo(Kelas::class); }
    public function orangTua() { return $this->hasOne(OrangTua::class); }
    public function presensis() { return $this->hasMany(Presensi::class); }
    public function nilais() { return $this->hasMany(Nilai::class); }
    public function pengumpulanTugas() { return $this->hasMany(PengumpulanTugas::class); }
}