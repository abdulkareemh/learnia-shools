<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

trait HasPagination
{
    /**
     * Apply pagination to query
     */
    public function scopePaginateResults(Builder $query, array $filters): LengthAwarePaginator
    {
        $perPage = $this->getPerPageFromFilters($filters);
        $page = $filters['page'] ?? 1;

        return $query->paginate($perPage, ['*'], 'page', $page);
    }

    /**
     * Get per page value with validation
     */
    public function getPerPageFromFilters(array $filters): int
    {
        $perPage = $filters['per_page'] ?? $this->getDefaultPerPage();

        // Validate per_page
        if (!is_numeric($perPage) || $perPage < 1) {
            return $this->getDefaultPerPage();
        }

        // Ensure per_page doesn't exceed maximum
        $maxPerPage = $this->getMaxPerPage();
        if ($perPage > $maxPerPage) {
            return $maxPerPage;
        }

        // Ensure per_page is in allowed sizes
        $allowedSizes = $this->getAllowedPerPageSizes();
        if (!empty($allowedSizes) && !in_array($perPage, $allowedSizes)) {
            return $this->getDefaultPerPage();
        }

        return (int) $perPage;
    }

    /**
     * Get default per page
     */
    protected function getDefaultPerPage(): int
    {
        return $this->defaultPerPage ?? 15;
    }

    /**
     * Get maximum per page
     */
    protected function getMaxPerPage(): int
    {
        return $this->maxPerPage ?? 100;
    }

    /**
     * Get allowed per page sizes
     */
    protected function getAllowedPerPageSizes(): array
    {
        return $this->allowedPerPageSizes ?? [10, 15, 25, 50, 100];
    }
}