<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Film extends Model
{
    use HasFactory;

    protected $table = 'film';
    protected $primaryKey = 'id_film';
    public $timestamps = true;

    protected $fillable = [
        'judul',
        'durasi',
        'genre',
        'rating',
    ];

    public function jadwal()
    {
        return $this->hasMany(Jadwal::class, 'id_film', 'id_film');
    }
}
