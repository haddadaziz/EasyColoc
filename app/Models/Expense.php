<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    public function colocation()
    {
        return $this->belongsTo(Colocation::class);
    }
}
