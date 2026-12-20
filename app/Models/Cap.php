<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cap extends Model
{
    //
    use SoftDeletes;

    protected $fillable = [
        "mushroom_id",
        'name',
        "cap_size",
        'cap_shape',
        'cap_suriace',
        'cap_color'
    ];
    protected $casts = [
        'cap_size' => 'array',
        'cap_shape' => 'array',
        'cap_suriace' => 'array',
        'cap_color' => 'array',
        'mushroom_id' => 'integer'
    ];

    public function mushroom(){
        return $this->BelongsTo(Mushroom::class,'mushroom_id');
    }

    

}
