<?php
namespace App\Controllers;

use App\Database\Models\Permission;
use App\Config\Validator;
use Flight;

class PermissionController
{
    protected $validator;

    public function __construct()
    {
        $this->validator = new Validator();
    }

    public function index() { Flight::json(Permission::all()); }

    public function store()
    {
        $data = Flight::request()->data->getData();

        if (!$this->validator->validate($data, ['name'=>'required|min:3'])) {
            Flight::json(['errors'=>$this->validator->errors()], 422);
            return;
        }

        $perm = Permission::create($data);
        Flight::json($perm, 201);
    }

    public function show($id)
    {
        $perm = Permission::find($id);
        if (!$perm) Flight::halt(404, json_encode(['error'=>'Permission not found']));
        Flight::json($perm);
    }

    public function update($id)
    {
        $perm = Permission::find($id);
        if (!$perm) Flight::halt(404, json_encode(['error'=>'Permission not found']));

        $data = Flight::request()->data->getData();
        if (!$this->validator->validate($data, ['name'=>'min:3'])) {
            Flight::json(['errors'=>$this->validator->errors()], 422);
            return;
        }

        $perm->update($data);
        Flight::json($perm);
    }

    public function destroy($id)
    {
        $perm = Permission::find($id);
        if (!$perm) Flight::halt(404, json_encode(['error'=>'Permission not found']));
        $perm->delete();
        Flight::json(['message'=>'Permission deleted']);
    }
}
