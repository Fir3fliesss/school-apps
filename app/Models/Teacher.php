<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use HasFactory;
    protected $table = 'teachers';
    protected $fillable = [
        'nip',
        'nama',
        'bidang_studi',
        'email',
        'created_at',
        'updated_at'
    ];
}
