<?php

namespace Modules\Permission\Models;

use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    protected $fillable = [
        'auth_code',
        'description'
    ];

    public function groups()
    {
        return $this->hasMany(Group::class);
    }
}
