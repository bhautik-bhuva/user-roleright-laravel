<?php

namespace RoleRight\UserAccess\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RBACConfiguration extends Model
{
    use HasFactory;

    protected $table = 'rbac_configuration';
    protected $primaryKey = 'id';

    protected $fillable = [
        'name',
        'config_key',
        'config_value',
        'user_visibility',
        'status',
        'created_at',
        'updated_at',
    ];
}
