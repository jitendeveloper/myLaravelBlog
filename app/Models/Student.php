<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    private $timestamp = false;

    protected $fillable = [
        'name', 'father_name', 'address'
    ];
}
