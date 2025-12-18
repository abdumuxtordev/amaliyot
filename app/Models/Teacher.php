<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use HasFactory;

    // protected $fillable = ['clinic_id', 'first_name', 'last_name', 'phone', 'age'];
    protected $guarded = [];
}