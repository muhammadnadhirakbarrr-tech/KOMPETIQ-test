<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Mahasiswa extends Model
{
    protected $table = 'mahasiswa';
    protected $primaryKey = 'id_Mahasiswa';
    public $timestamps = false;
    protected $guarded = [];
    public function asesmen()
    {
        return $this->hasMany(Asesmen::class, 'id_mahasiswa', 'id_Mahasiswa');
    }
}