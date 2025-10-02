<?php
namespace App\Database\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model {
    protected $table = 'roles';
    protected $fillable = ['name', 'description'];

    // timestamps ativos por padrão

    // Relacionamento com usuários (N:N)
    public function users()
    {
        return $this->belongsToMany(User::class, 'role_user', 'role_id', 'user_id');
    }

    // Relacionamento com permissões (N:N)
    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'permission_role', 'role_id', 'permission_id');
    }
}
