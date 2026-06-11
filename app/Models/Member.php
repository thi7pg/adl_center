<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;



class Member extends Model
{
    protected $fillable = ['name', 'email', 'phone', 'role'];

    public function instruments()
    {
        return $this->belongsToMany(Instrument::class, 'member_instrument');
    }

    public function assignments()
    {
        return $this->hasMany(Assignment::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
}
