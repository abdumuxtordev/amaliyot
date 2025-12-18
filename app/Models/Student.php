<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    // protected $fillable = ['clinic_id', 'first_name', 'last_name', 'phone', 'birthday', 'address', 'group_id', 'status'];
    protected $guarded = [];
}