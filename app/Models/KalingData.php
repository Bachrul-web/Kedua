<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KalingData extends Model
{
    protected $fillable = [
        'user_id',
        'year_month',
        'jumlah_penduduk',
        'jumlah_kk',
        'laki_laki',
        'perempuan',
        'meninggal',
        'disabilitas',
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
