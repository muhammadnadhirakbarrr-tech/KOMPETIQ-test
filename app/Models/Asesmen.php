<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Asesmen extends Model
{
    protected $table = 'asesmen';
    protected $primaryKey = 'id_asesmen';
    public $timestamps = false;
    protected $guarded = [];
    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'id_mahasiswa', 'id_Mahasiswa');
    }
}