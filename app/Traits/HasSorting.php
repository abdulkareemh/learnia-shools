<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait HasSorting
{
    /**
     * Apply sorting to query
     */
    public function scopeApplySorting(Builder $query, array $filters): Builder
    {
        $sortField = $filters['sort_by'] ?? $filters['sort'] ?? $this->getDefaultSortField();
        $sortDirection = $filters['sort_direction'] ?? $this->getDefaultSortDirection();

        // Validate sort direction
        if (!in_array(strtolower($sortDirection), ['asc', 'desc'])) {
            $sortDirection = $this->getDefaultSortDirection();
        }

        $sortableFields = $this->getSortableFields();

        // Handle predefined sort options
        if (in_array($sortField, ['popular', 'recent', 'rating', 'title'])) {
            return $this->applyPredefinedSort($query, $sortField, $sortDirection);
        }

        // Handle custom sortable fields
        if (isset($sortableFields[$sortField])) {
            $config = $sortableFields[$sortField];
            $this->applySortField($query, $sortField, $sortDirection, $config);
        } else {
            // Fallback to default sorting
            $query->orderBy($this->getDefaultSortField(), $this->getDefaultSortDirection());
        }

        return $query;
    }

    /**
     * Apply predefined sort options
     */
    protected function applyPredefinedSort(Builder $query, string $sortField, string $direction): Builder
    {
        switch ($sortField) {
            case 'popular':
                $query->orderByDesc('enrollments_count');
                break;

            case 'recent':
                $query->orderByDesc('created_at');
                break;

            case 'rating':
                $query->orderByDesc('ratings_avg_stars');
                break;

            case 'title':
                $query->orderBy('title', $direction);
                break;

            default:
                $query->orderBy($this->getDefaultSortField(), $this->getDefaultSortDirection());
                break;
        }

        return $query;
    }

    /**
     * Apply sort field with configuration
     */
    protected function applySortField(Builder $query, string $field, string $direction, array $config): void
    {
        $column = $config['column'] ?? $field;
        $relation = $config['relation'] ?? null;

        if ($relation) {
            $query->orderBy(
                $relation . '.' . $column,
                $direction
            );
        } else {
            $query->orderBy($column, $direction);
        }
    }

    /**
     * Get default sort field
     */
    protected function getDefaultSortField(): string
    {
        return $this->defaultSortField ?? 'id';
    }

    /**
     * Get default sort direction
     */
    protected function getDefaultSortDirection(): string
    {
        return $this->defaultSortDirection ?? 'asc';
    }

    /**
     * Get sortable fields - override in model
     */
    protected function getSortableFields(): array
    {
        return [];
    }
}