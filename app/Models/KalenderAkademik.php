<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class KalenderAkademik extends Model
{
    use HasFactory;
    protected $table = 'kalender_akademiks';
    protected $fillable = ['nama_kegiatan', 'tanggal_mulai', 'tanggal_selesai'];
    protected $casts = ['tanggal_mulai' => 'date', 'tanggal_selesai' => 'date'];
}