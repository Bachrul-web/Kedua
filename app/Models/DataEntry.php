<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * App\Models\DataEntry
 *
 * @property int    $id
 * @property string $name
 * @property float  $value
 * @property string $description
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at   // diisi jika SoftDeletes dipakai
 */
class DataEntry extends Model
{
    use HasFactory;
    // use SoftDeletes;      // aktifkan kalau ingin soft-delete

    /**
     * Mass-assignable attributes.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'value',
        'description',
        'user_id', // contoh foreign key
    ];

    /**
     * Cast native types (opsional tapi direkomendasikan).
     *
     * @var array<string, string>
     */
    protected $casts = [
        'value' => 'float',
    ];

    public static function getFillableData($user)
    {
    $latest = $user->dataEntries()->latest()->first();
    return $latest && is_array($latest->data) ? $latest->data : [];
    }

}