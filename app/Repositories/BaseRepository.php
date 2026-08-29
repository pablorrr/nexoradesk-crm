<?php

namespace App\Repositories;

use App\Repositories\Contracts\RepositoryInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Bazowa klasa Repository odpowiedzialna za wspólną obsługę modeli Eloquent.
 *
 * Udostępnia podstawowe operacje CRUD oraz wyszukiwanie, filtrowanie,
 * sortowanie, relacje i paginację. Konkretne Repository mogą dziedziczyć
 * po tej klasie, dzięki czemu nie trzeba powtarzać tej samej logiki.
 *
 * Builder (Eloquent\Builder) reprezentuje zapytanie do bazy danych.
 * Jest używany wtedy, gdy Repository buduje zapytanie krok po kroku,
 * np. za pomocą where(), with(), orderBy() lub search(), zanim dane
 * zostaną faktycznie pobrane z bazy.
 */
abstract class BaseRepository implements RepositoryInterface
{
    protected Model|Builder $model;

    public function __construct(Model $model)
    {
        $this->model = $model;
    }

    public function all(): Collection
    {
        return $this->model instanceof Builder
            ? $this->model->get()
            : $this->model->all();
    }

    public function find(int $id): ?Model
    {
        return $this->model->find($id);
    }

    public function create(array $data): Model
    {
        return $this->getModel()->create($data);
    }

    public function update(int $id, array $data): Model
    {
        $model = $this->find($id);

        if (!$model) {
            throw new \Illuminate\Database\Eloquent\ModelNotFoundException();
        }

        $model->update($data);

        return $model->fresh();
    }

    public function delete(int $id): bool
    {
        return $this->getModel()->destroy($id) > 0;
    }

    public function get(): Collection
    {
        return $this->model->get();
    }

    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return $this->model->paginate($perPage);
    }

    public function with(array $relations): self
    {
        $this->model = $this->model->with($relations);

        return $this;
    }

    public function where(
        string $column,
        string $operator,
        mixed $value = null
    ): self {
        $this->model = $this->model->where(
            $column,
            $operator,
            $value
        );

        return $this;
    }

    public function orderBy(
        string $column,
        string $direction = 'asc'
    ): self {
        $this->model = $this->model->orderBy(
            $column,
            $direction
        );

        return $this;
    }

    public function search(
        string $term,
        array $columns = []
    ): self {
        if (empty($columns)) {
            $columns = ['name', 'email'];
        }

        $query = $this->model instanceof Builder
            ? $this->model
            : $this->model->newQuery();

        $query->where(function (Builder $query) use ($term, $columns) {

            foreach ($columns as $index => $column) {

                if ($index === 0) {
                    $query->where(
                        $column,
                        'like',
                        "%{$term}%"
                    );
                } else {
                    $query->orWhere(
                        $column,
                        'like',
                        "%{$term}%"
                    );
                }
            }

        });

        $this->model = $query;

        return $this;
    }

    protected function getModel(): Model
    {
        if ($this->model instanceof Builder) {
            return $this->model->getModel();
        }

        return $this->model;
    }
}
