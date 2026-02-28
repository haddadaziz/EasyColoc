<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Colocation extends Model
{
    protected $fillable = ['name', 'invitation_token', 'status'];
    public function users()
    {
        return $this->belongsToMany(User::class)->withPivot('role');
    }
    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }
    public function categories()
    {
        return $this->hasMany(Category::class);
    }
}
