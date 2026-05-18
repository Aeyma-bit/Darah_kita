<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donor extends Model
{
    protected $fillable = [
        'nama', 'email', 'no_hp', 'golongan_darah',
        'rhesus', 'tanggal_donor', 'kota', 'pesan'
    ];
}