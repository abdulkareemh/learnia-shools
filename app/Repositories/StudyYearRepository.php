<?php

namespace App\Repositories;

use App\Models\StudyYear;
use Illuminate\Database\Eloquent\Collection;

class StudyYearRepository extends BaseRepository
{
    public function __construct(StudyYear $model)
    {
        parent::__construct($model);
    }

    /**
     * Get all active study years
     */
    public function getActive(): Collection
    {
        return $this->query()
            ->orderBy('name')
            ->get();
    }

    /**
     * Find study year by name
     */
    public function findByName(string $name): ?StudyYear
    {
        return $this->query()
            ->where('name', $name)
            ->first();
    }
}