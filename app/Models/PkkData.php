<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PkkData extends Model
{
    protected $fillable = [
        'user_id',
        'year_month',
        'ibu_hamil',
        'lansia',
        'balita',
        'remaja',
        'pengelolaan_sampah',
        'umkm',
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
