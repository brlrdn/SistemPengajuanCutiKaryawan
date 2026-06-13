<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Karyawan extends Model
{
    use HasFactory;

    protected $table = 'employees';

    protected $keyType = 'int';

    protected $fillable = [
        'nama',
        'divisi',
        'sisa_jatah_cuti',
    ];
}
