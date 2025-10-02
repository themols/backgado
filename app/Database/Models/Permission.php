<?php
namespace App\Database\Models;

use Illuminate\Database\Eloquent\Model;

class Permission extends Model {
    protected $table = 'permissions';
    protected $fillable = ['name', 'description'];

    // timestamps ativos por padrão

    // Relacionamento com roles (N:N)
    public function roles()
    {
        return $this->belongsToMany(Role::class, 'permission_role', 'permission_id', 'role_id');
    }
}
