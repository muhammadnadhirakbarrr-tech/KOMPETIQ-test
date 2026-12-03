<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Skill extends Model
{
    protected $table = 'skill';
    protected $primaryKey = 'id_skill';
    public $timestamps = false;
    protected $guarded = [];
    public function minat()
    {
        return $this->belongsTo(Minat::class, 'id_minat', 'id_Minat');
    }
}