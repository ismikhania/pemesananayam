<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    protected $table = 'tb_layanan';

    protected $primaryKey = 'lay_id';

    public $timestamps = false;

    protected $fillable = [
        'lay_jenis',
        'lay_harga',
    ];
}
