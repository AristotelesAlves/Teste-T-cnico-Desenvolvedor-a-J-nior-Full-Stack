<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Departments extends Model
{   
   /** @use HasFactory<\Database\Factories\DepartmentsFactory> */
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'name',
        'status',
        'deleted_at'
    ];
}
