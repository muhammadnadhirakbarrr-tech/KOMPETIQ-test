<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lomba extends Model
{
    protected $table = 'lomba';
    protected $primaryKey = 'id_lomba';
    public $timestamps = false;
    protected $guarded = [];

    public function cabang(): HasMany
    {
        return $this->hasMany(CabangLomba::class, 'id_lomba', 'id_lomba');
    }

    public function minat(): BelongsTo
    {
        return $this->belongsTo(Minat::class, 'id_minat', 'id_Minat');
    }
}
