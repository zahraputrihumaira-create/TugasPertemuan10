<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Masyarakat extends Model
{
    protected $fillable = [
        'nomor_kk',
        'nomor_ktp',
        'nama',
        'alamat',
        'jenis_kelamin'
    ];
    public function keluhan()
    {
        return $this->hasMany(keluhan::class, 'masyarakat_id');
    }
}
