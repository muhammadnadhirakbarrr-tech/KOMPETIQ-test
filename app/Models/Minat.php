<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Minat extends Model
{
    protected $table = 'minat';
    protected $primaryKey = 'id_Minat';
    public $timestamps = false;
    protected $guarded = [];
    public function skills()
    {
        return $this->hasMany(Skill::class, 'id_minat', 'id_Minat');
    }
}