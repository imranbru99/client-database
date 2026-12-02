<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientRow extends Model
{
    protected $table = 'client_rows';

    protected $fillable = ['client', 'city', 'segment', 'started_year'];

    protected $casts = [];
}
