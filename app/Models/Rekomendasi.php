<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Rekomendasi extends Model
{
    protected $table = 'rekomendasi';
    protected $primaryKey = 'id_rekomendasi';
    public $timestamps = false;
    protected $guarded = [];

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'id_mahasiswa', 'id_Mahasiswa');
    }

    public function lomba()
    {
        return $this->belongsTo(Lomba::class, 'id_lomba', 'id_lomba');
    }

    public function minat()
    {
        return $this->belongsTo(Minat::class, 'id_minat', 'id_minat');
    }
}