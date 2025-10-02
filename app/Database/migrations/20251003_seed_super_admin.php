<?php
use App\Config\Migration;
use App\Database\Models\User;
use App\Database\Models\Role;

return new class extends Migration {
    public function up()
    {
        // Verifica se a tabela users existe
        if (!\Illuminate\Database\Capsule\Manager::schema()->hasTable('users')) {
            throw new Exception("Tabela users não existe, rode as migrations primeiro!");
        }

        // Checa se o usuário já existe
        $user = User::where('email', 'adm@ems.dev')->first();

        if (!$user) {
            // Cria usuário
            $user = User::create([
                'name' => 'adm',
                'email' => 'adm@ems.dev',
                'password' => password_hash('adm@ems.dev', PASSWORD_BCRYPT),
            ]);
        }

        // Busca a role SUPER_ADM
        $role = Role::where('name', 'SUPER_ADM')->first();
        if (!$role) {
            throw new Exception("Role SUPER_ADM não encontrada. Rode a migration de roles primeiro!");
        }

        // Associa usuário à role, se ainda não estiver
        if (!$user->roles()->where('role_id', $role->id)->exists()) {
            $user->roles()->attach($role->id);
        }

        echo "Usuário 'adm' com role 'SUPER_ADM' criado/atualizado com sucesso.\n";
    }

    public function down()
    {
        // Remove associação com SUPER_ADM
        $user = User::where('email', 'adm@ems.dev')->first();
        if ($user) {
            $role = Role::where('name', 'SUPER_ADM')->first();
            if ($role) {
                $user->roles()->detach($role->id);
            }

            // Remove usuário
            $user->delete();
        }
    }
};
