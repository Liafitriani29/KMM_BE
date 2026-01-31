<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
protected $fillable = [
    'kode',
    'nama',
    'jenis',
    'satuan',
    'saldo',
    'minimal_saldo',
];


}

