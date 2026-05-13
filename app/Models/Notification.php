<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $fillable = [
        'admin_id',
        'prisoner_id',
        'visit_id',
        'type',
        'message',
        'is_read',
        'read_at'
    ];

    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }

    public function prisoner()
    {
        return $this->belongsTo(Prisoner::class);
    }

    public function visit()
    {
        return $this->belongsTo(Visit::class);
    }
}