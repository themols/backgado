<?php
namespace App\Database\Repositories;

use App\Config\BaseRepository;
use App\Database\Models\Role;

class RoleRepository extends BaseRepository
{
    public function __construct()
    {
        $this->model = new Role();
    }
}
