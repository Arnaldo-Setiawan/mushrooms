<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ring extends Model
{
    //
    use SoftDeletes;

    protected $fillable = [
        "mushroom_id",
        'name',
        "has_ring",
        "ring_type",
        "ring_color"
    ];
    protected $casts = [
        "mushroom_id" => 'integer',
        "has_ring" => 'boolean',
        "ring_type" => 'array',
        "ring_color" => 'array'
    ];
    public function mushroom()
    {
        return $this->BelongsTo(Mushroom::class, 'mushroom_id');
    }
}
