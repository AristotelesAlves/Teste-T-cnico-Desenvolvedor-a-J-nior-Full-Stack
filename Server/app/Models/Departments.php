<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Departments extends Model
{   
   /** @use HasFactory<\Database\Factories\DepartmentsFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'status',
    ];

    protected $attributes = [
        'status' => 'active'
    ];


    /**
     * @return HasMany<Items, Departments>
     */
    public function items(): HasMany
    {
        /** @var HasMany<Items, Departments> $relation*/
        $relation = $this->hasMany(Items::class, 'department_id'); 
        return $relation;
    }
}
