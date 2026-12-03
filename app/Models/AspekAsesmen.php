<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class AspekAsesmen extends Model
{
    protected $table = 'aspek_asesmen';
    protected $primaryKey = 'id_aspek';
    public $timestamps = false;
    protected $guarded = [];
}