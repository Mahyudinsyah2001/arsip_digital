<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lhk extends Model
{
    use HasFactory;
    protected $fillable = ['nama', 'tahun','bidang', 'status', 'berkas'];
}
