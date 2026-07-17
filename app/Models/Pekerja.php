<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['no_pekerja', 'nama', 'nric', 'password_hash', 'jawatan', 'no_tel', 'email', 'kadar_elaun', 'tarikh_mula', 'status_aktif'])]
class Pekerja extends Model
{
    protected $table = 'pekerja';

    protected $primaryKey = 'id_pekerja';

    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'kadar_elaun' => 'decimal:2',
            'tarikh_mula' => 'date',
            'status_aktif' => 'boolean',
        ];
    }
}
