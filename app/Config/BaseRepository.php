<?php
namespace App\Config;

use Illuminate\Database\Eloquent\Model;

abstract class BaseRepository
{
    /**
     * @var Model
     */
    protected $model;

    /**
     * Retorna todos os registros
     */
    public function all()
    {
        return $this->model->all();
    }

    /**
     * Busca um registro pelo ID
     */
    public function find($id)
    {
        return $this->model->find($id);
    }

    /**
     * Busca um registro por algum campo
     */
    public function findBy(string $field, $value)
    {
        return $this->model->where($field, $value)->first();
    }

    /**
     * Cria um novo registro
     */
    public function create(array $data)
    {
        return $this->model->create($data);
    }

    /**
     * Atualiza um registro existente
     */
    public function update(Model $model, array $data)
    {
        $model->update($data);
        return $model;
    }

    /**
     * Deleta um registro
     */
    public function delete(Model $model)
    {
        return $model->delete();
    }
}
