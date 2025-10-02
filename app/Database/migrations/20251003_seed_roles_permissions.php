<?php
use App\Config\Migration;

return new class extends Migration {
    public function up()
    {
        // Insere Roles
        $roles = ['VIP', 'MODERADOR', 'ADMINISTRADOR', 'SUPER_ADM'];
        foreach ($roles as $role) {
            if (!$this->schema->hasTable('roles')) {
                throw new Exception("Tabela roles não existe, rode as migrations primeiro!");
            }
            $exists = \Illuminate\Database\Capsule\Manager::table('roles')->where('name', $role)->exists();
            if (!$exists) {
                \Illuminate\Database\Capsule\Manager::table('roles')->insert([
                    'name' => $role,
                    'description' => "Papel $role",
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);
            }
        }

        // Insere Permissions
        $entities = ['user', 'role', 'permission'];
        $actions  = ['create', 'read', 'edit', 'update', 'delete'];

        foreach ($entities as $entity) {
            foreach ($actions as $action) {
                $permName = "{$entity}_{$action}";
                $exists = \Illuminate\Database\Capsule\Manager::table('permissions')->where('name', $permName)->exists();
                if (!$exists) {
                    \Illuminate\Database\Capsule\Manager::table('permissions')->insert([
                        'name' => $permName,
                        'description' => "Permissão para {$action} {$entity}",
                        'created_at' => date('Y-m-d H:i:s'),
                        'updated_at' => date('Y-m-d H:i:s'),
                    ]);
                }
            }
        }
    }

    public function down()
    {
        // Remove roles
        $roles = ['VIP', 'MODERADOR', 'ADMINISTRADOR', 'SUPER_ADM'];
        \Illuminate\Database\Capsule\Manager::table('roles')->whereIn('name', $roles)->delete();

        // Remove permissions
        $entities = ['user', 'role', 'permission'];
        $actions  = ['create', 'read', 'edit', 'update', 'delete'];

        $perms = [];
        foreach ($entities as $entity) {
            foreach ($actions as $action) {
                $perms[] = "{$entity}_{$action}";
            }
        }
        \Illuminate\Database\Capsule\Manager::table('permissions')->whereIn('name', $perms)->delete();
    }
};
