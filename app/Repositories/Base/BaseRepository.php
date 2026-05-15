<?php

namespace App\Repositories\Base;

use Illuminate\Database\Eloquent\Model;

class BaseRepository
{
    public function __construct(protected Model $model)
    {
    }

    public function all($columns = ['*']): mixed
    {
        return $this->model->all($columns);
    }

    public function paginate(int $pageSize = 24): mixed
    {
        return $this->model->paginate($pageSize);
    }

    public function create(array $data): mixed
    {
        return $this->model->create($data);
    }

    public function findOrFail(int $id): mixed
    {
        return $this->model->findOrFail($id);
    }

    public function find(int $id): mixed
    {
        return $this->model->find($id);
    }

    public function update(Model $entity, array $data): bool
    {
        return $entity->update($data);
    }

    public function delete(Model $entity): bool|null
    {
        return $entity->delete();
    }

}
