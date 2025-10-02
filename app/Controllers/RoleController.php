<?php
namespace App\Controllers;

use App\Database\Models\Role;
use App\Config\Validator;
use Flight;

class RoleController
{
    protected $validator;

    public function __construct()
    {
        $this->validator = new Validator();
    }

    public function index() { Flight::json(Role::all()); }

    public function store()
    {
        $data = Flight::request()->data->getData();

        if (!$this->validator->validate($data, ['name' => 'required|min:3'])) {
            Flight::json(['errors'=>$this->validator->errors()], 422);
            return;
        }

        $role = Role::create($data);
        Flight::json($role, 201);
    }

    public function show($id)
    {
        $role = Role::find($id);
        if (!$role) Flight::halt(404, json_encode(['error' => 'Role not found']));
        Flight::json($role);
    }

    public function update($id)
    {
        $role = Role::find($id);
        if (!$role) Flight::halt(404, json_encode(['error' => 'Role not found']));

        $data = Flight::request()->data->getData();
        if (!$this->validator->validate($data, ['name' => 'min:3'])) {
            Flight::json(['errors'=>$this->validator->errors()], 422);
            return;
        }

        $role->update($data);
        Flight::json($role);
    }

    public function destroy($id)
    {
        $role = Role::find($id);
        if (!$role) Flight::halt(404, json_encode(['error' => 'Role not found']));
        $role->delete();
        Flight::json(['message'=>'Role deleted']);
    }
}
