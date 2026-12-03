<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CabangLomba extends Model
{
    protected $table = 'cabang_lomba';
    protected $primaryKey = 'id_cabang';
    protected $guarded = [];

    public function lomba(): BelongsTo
    {
        return $this->belongsTo(Lomba::class, 'id_lomba', 'id_lomba');
    }

    public function minat(): BelongsTo
    {
        return $this->belongsTo(Minat::class, 'id_minat', 'id_Minat');
    }
}
