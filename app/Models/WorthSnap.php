<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorthSnap extends Model
{
    protected $table = 'worth_snaps';

    protected $fillable = ['as_of', 'own', 'owe', 'note'];

    protected $casts = ['as_of' => 'date', 'own' => 'decimal:2', 'owe' => 'decimal:2'];
}
