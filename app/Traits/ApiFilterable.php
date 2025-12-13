<?php

namespace App\Traits;

use Illuminate\Http\Request;

trait ApiFilterable
{
    /**
     * Apply search, sorting, pagination, and optional filters to a query.
     */
    public function scopeApplyFilters($query, Request $request, array $searchable = [], array $sortable = [], array $filters = []): void
    {
        // search
        $search = trim((string) $request->query('search', ''));
        if ($search !== '' && $searchable) {
            $query->where(function ($q) use ($search, $searchable) {
                foreach ($searchable as $idx => $col) {
                    $method = $idx === 0 ? 'where' : 'orWhere';
                    $q->{$method}($col, 'like', "%{$search}%");
                }
            });
        }

        // custom filters with exact match (e.g., category_id, supplier_id)
        foreach ($filters as $param => $column) {
            $val = $request->query($param);
            if ($val !== null && $val !== '') {
                $query->where($column, $val);
            }
        }

        // sorting
        $sortBy = $request->query('sort_by', 'created_at');
        $sortDir = strtolower((string) $request->query('sort_dir', 'desc')) === 'asc' ? 'asc' : 'desc';
        if (! in_array($sortBy, $sortable, true)) {
            $sortBy = 'created_at';
        }
        if ($sortBy) {
            $query->orderBy($sortBy, $sortDir);
        }
    }
}
