<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peluang extends Model
{
    protected $table = 'peluang';
    protected $primaryKey = 'id_peluang';
    protected $fillable = ['nama', 'skor'];
}
