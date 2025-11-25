<?php

namespace App\Services;

use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;

abstract class BaseService
{
    protected BaseRepository $repository;

    public function __construct(BaseRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Get all records
     */
    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    /**
     * Find record by ID
     */
    public function findById(int $id): ?Model
    {
        return $this->repository->find($id);
    }

    /**
     * Get record by ID or throw exception
     */
    public function getById(int $id): Model
    {
        $record = $this->repository->find($id);

        if (!$record) {
            throw new \Exception('Record not found');
        }

        return $record;
    }

    /**
     * Create new record
     */
    public function create(array $data): Model
    {
        $validatedData = $this->validateData($data);
        return $this->repository->create($validatedData);
    }

    /**
     * Update existing record
     */
    public function update(int $id, array $data): Model
    {
        $record = $this->getById($id);
        $validatedData = $this->validateData($data, $record);

        $this->repository->update($id, $validatedData);

        return $this->repository->find($id);
    }

    /**
     * Delete record
     */
    public function delete(int $id): bool
    {
        $record = $this->getById($id);
        return $this->repository->delete($id);
    }

    /**
     * Get paginated records
     */
    public function getPaginated(array $filters = []): LengthAwarePaginator
    {
        return $this->repository->paginate($filters);
    }

    /**
     * Validate data - override in child classes
     */
    protected function validateData(array $data, ?Model $record = null): array
    {
        // Override in child classes for specific validation
        return $data;
    }
}