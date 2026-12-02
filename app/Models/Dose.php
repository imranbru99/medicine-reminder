<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dose extends Model
{
    protected $table = 'doses';

    protected $fillable = ['medicine', 'due_at', 'amount', 'taken'];

    protected $casts = ['due_at' => 'datetime', 'taken' => 'boolean'];
}
