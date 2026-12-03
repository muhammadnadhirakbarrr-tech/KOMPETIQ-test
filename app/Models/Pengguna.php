<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
class Pengguna extends Authenticatable
{
    protected $table = 'pengguna';
    protected $primaryKey = 'idPengguna';
    public $timestamps = false;
    protected $guarded = [];

    protected $hidden = [
        'password',
    ];

    public function getAuthPassword()
    {
        return $this->password;
    }
}