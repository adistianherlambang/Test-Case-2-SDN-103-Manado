<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Guru extends Model
{
    use HasFactory;
    protected $fillable = ['user_id', 'nip', 'nuptk', 'spesialisasi'];
    public function user() { return $this->belongsTo(User::class); }
    public function jadwals() { return $this->hasMany(Jadwal::class); }
    public function materis() { return $this->hasMany(Materi::class); }
}