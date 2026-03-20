<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Berita extends Model
{
    use HasFactory;
    protected $fillable = ['judul', 'slug', 'konten', 'image', 'author_id', 'published_at'];
    protected $casts = ['published_at' => 'datetime'];
    public function author() { return $this->belongsTo(User::class, 'author_id'); }
}