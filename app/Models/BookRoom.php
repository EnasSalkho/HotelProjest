<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookRoom extends Model
{
    protected $fillable = [
        'room_id',
        'name',
        'email',
        'phone',
        'start_date',
        'end_date',
    ];
}
