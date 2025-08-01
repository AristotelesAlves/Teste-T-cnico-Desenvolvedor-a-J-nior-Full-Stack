<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Departments;



class Items extends Model
{

    /** 
     * @use HasFactory<\Database\Factories\ItemsFactory> 
     */
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        "name",
        "description",
        "status",
        "quantity",
        "department_id"
    ];

    protected $attributes = [
        'status' => 'active',
    ];

    /**
     * @return BelongsTo<Departments, Items>
     */
    public function department(): BelongsTo
    {
        /** @var BelongsTo<Departments, Items> $relation */
        $relation = $this->belongsTo(Departments::class);
        return $relation;
    }

    /**
     *
     * @param int $value
     */
    public function setQuantityAttribute(int $value): void
    {
        $this->attributes['quantity'] = max(0, $value);
    }

    /**
     *
     * @param string|null $value
     */
    public function setDescriptionAttribute(?string $value): void
    {
        $this->attributes['description'] = empty(trim($value)) ? null : $value;
    }

}
