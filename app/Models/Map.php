<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Map extends Model
{
    use HasFactory;

    protected $table = 'maps';
    protected $fillable = [
        'lat_long',
        'dusun_id',
        'identitas_rw_id',
        'identitas_rt_id'
    ];

    public function dusun()
    {
        return $this->belongsTo(Dusun::class);
    }

    public function identitasRw()
    {
        return $this->belongsTo(IdentitasRw::class, 'identitas_rw_id');
    }

    public function identitasRt()
    {
        return $this->belongsTo(IdentitasRt::class, 'identitas_rt_id');
    }
}