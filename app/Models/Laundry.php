<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Laundry extends Model
{
    protected $table = 'laundries';

    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $guarded = [];
}