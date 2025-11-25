<?php

namespace App\Repositories;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;

abstract class BaseRepository
{
    protected Model $model;

    public function __construct(Model $model)
    {
        $this->model = $model;
    }

    /**
     * Get fresh query instance
     */
    protected function query()
    {
        return $this->model->newQuery();
    }

    /**
     * Find record by ID
     */
    public function find(int $id): ?Model
    {
        return $this->query()->find($id);
    }

    /**
     * Find record by ID or fail
     */
    public function findOrFail(int $id): Model
    {
        return $this->query()->findOrFail($id);
    }

    /**
     * Get all records
     */
    public function all(): Collection
    {
        return $this->query()->get();
    }

    /**
     * Create new record
     */
    public function create(array $data): Model
    {
        return $this->query()->create($data);
    }

    /**
     * Update record by ID
     */
    public function update(int $id, array $data): bool
    {
        return $this->query()->where('id', $id)->update($data);
    }

    /**
     * Delete record by ID
     */
    public function delete(int $id): bool
    {
        return $this->query()->where('id', $id)->delete();
    }

    /**
     * Check if record exists
     */
    public function exists(int $id): bool
    {
        return $this->query()->where('id', $id)->exists();
    }

    /**
     * Count records
     */
    public function count(): int
    {
        return $this->query()->count();
    }

    /**
     * Get paginated results with filters and sorting
     */
    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->query();

        // Apply filters if model supports them
        if (method_exists($this->model, 'applyFilters')) {
            $query->applyFilters($filters);
        }

        // Apply sorting if model supports it
        if (method_exists($this->model, 'applySorting')) {
            $query->applySorting($filters);
        }

        return $query->paginate($perPage);
    }
}