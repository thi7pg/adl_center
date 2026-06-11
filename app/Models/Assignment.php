<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Assignment extends Model
{
    protected $fillable = ['member_id', 'service_id', 'role'];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
