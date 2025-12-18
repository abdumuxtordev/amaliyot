<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guruh extends Model
{
    use HasFactory;

    // protected $fillable = ['clinic_id', 'name', 'room', 'science_id', 'teacher_id', 'time', 'days'];
    protected $guarded = [];
}