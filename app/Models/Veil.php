<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Veil extends Model
{
    protected $fillable = [
        "mushroom_id",
        'name',
        "veil_type",
        "veil_color"
    ];
    protected $casts = [
        "mushroom_id" => 'integer',
        "veil_color" => 'array',
        "veil_type"=>'string'

    ];
    public function mushroom()
    {
        return $this->BelongsTo(Mushroom::class, 'mushroom_id');
    }
}
