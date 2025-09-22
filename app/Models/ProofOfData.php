<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProofOfData extends Model
{
    protected $table = 'proof_of_data';

    protected $fillable = [
        'proof_name',
        'slug',
    ];
}

