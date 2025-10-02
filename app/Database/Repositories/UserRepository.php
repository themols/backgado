<?php
namespace App\Database\Repositories;

use App\Config\BaseRepository;
use App\Database\Models\User;

class UserRepository extends BaseRepository
{
    public function __construct()
    {
        $this->model = new User();
    }

    // Você pode adicionar métodos específicos de User aqui, ex:
    public function findByEmail($email)
    {
        return $this->findBy('email', $email);
    }
}
