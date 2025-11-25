<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait HasFilters
{
    /**
     * Apply filters to query
     */
    public function scopeApplyFilters(Builder $query, array $filters): Builder
    {
        if (empty($filters)) {
            return $query;
        }

        $filterableFields = $this->getFilterableFields();

        foreach ($filters as $field => $value) {
            if (!isset($filterableFields[$field]) || $value === null || $value === '') {
                continue;
            }

            $config = $filterableFields[$field];
            $type = $config['type'] ?? 'exact';

            $this->applyFilter($query, $field, $value, $config, $type);
        }

        return $query;
    }

    /**
     * Apply individual filter
     */
    protected function applyFilter(Builder $query, string $field, $value, array $config, string $type): void
    {
        $column = $config['column'] ?? $field;
        $relation = $config['relation'] ?? null;

        switch ($type) {
            case 'like':
                if ($relation) {
                    $query->whereHas($relation, function ($q) use ($column, $value) {
                        $q->where($column, 'like', "%{$value}%");
                    });
                } else {
                    $query->where($column, 'like', "%{$value}%");
                }
                break;

            case 'exact':
                if ($relation) {
                    $query->whereHas($relation, function ($q) use ($column, $value) {
                        $q->where($column, $value);
                    });
                } else {
                    $query->where($column, $value);
                }
                break;

            case 'in':
                $values = is_array($value) ? $value : explode(',', $value);
                if ($relation) {
                    $query->whereHas($relation, function ($q) use ($column, $values) {
                        $q->whereIn($column, $values);
                    });
                } else {
                    $query->whereIn($column, $values);
                }
                break;

            case 'range':
                if (is_array($value) && count($value) === 2) {
                    [$min, $max] = $value;
                    if ($min !== null) {
                        $query->where($column, '>=', $min);
                    }
                    if ($max !== null) {
                        $query->where($column, '<=', $max);
                    }
                }
                break;

            case 'date':
                if (isset($value['from'])) {
                    $query->whereDate($column, '>=', $value['from']);
                }
                if (isset($value['to'])) {
                    $query->whereDate($column, '<=', $value['to']);
                }
                break;

            case 'boolean':
                $query->where($column, (bool) $value);
                break;

            case 'custom':
                if (isset($config['callback']) && is_callable($config['callback'])) {
                    $config['callback']($query, $value);
                }
                break;
        }
    }

    /**
     * Get filterable fields - override in model
     */
    protected function getFilterableFields(): array
    {
        return [];
    }
}