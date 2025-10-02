<?php
namespace App\Database\Repositories;

use App\Config\BaseRepository;
use App\Database\Models\Permission;

class PermissionRepository extends BaseRepository
{
    public function __construct()
    {
        $this->model = new Permission();
    }
}
