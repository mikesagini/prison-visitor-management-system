<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Prisoner;

class PrisonerLog extends Model
{
    protected $fillable = [
        'prisoner_id',
        'admin_id',
        'action',
        'description',
    ];

    /**
     * The prisoner this log belongs to.
     */
    public function prisoner()
    {
        return $this->belongsTo(Prisoner::class);
    }

    /**
     * The admin (user) who performed this action.
     */
    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}