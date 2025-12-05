<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PermissionRole extends Model
{
    protected $table = 'permission_role';
    protected $fillable = [
        'role_id', 'permission_id'
    ];

    public $timestamps = true;

    public function users()
    {
        return $this->belongsTo(User::class, 'role_id', 'role_id');
    }
}
