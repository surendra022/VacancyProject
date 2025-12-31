<?php

namespace App\Traits;


use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;

trait ApiFilterTrait
{
    protected function applyFilters(Builder $query, Request $request, array $searchableFields = []): Builder
    {
        if ($request->filled('search') && !empty($searchableFields)) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm, $searchableFields) {
                foreach ($searchableFields as $field) {
                    $q->orWhere($field, 'LIKE', "%{$searchTerm}%");
                }
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->boolean('status'));
        }

        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        $sortField = $request->get('sort_by', 'created_at');
        $sortDirection = strtolower($request->get('sort_direction', 'desc')) === 'asc' ? 'asc' : 'desc';

        $query->orderBy($sortField, $sortDirection);

        return $query;
    }

    protected function getPaginatedResponse(
        Builder $query,
        Request $request,
        array $with = []
    ): array {
        // eager loading
        if (!empty($with)) {
            $query->with($with);
        }
    
        // paginated flag (default: true)
        $paginated = $request->has('paginated')
            ? filter_var($request->get('paginated'), FILTER_VALIDATE_BOOLEAN)
            : true;
    
        // return ALL data (no pagination)
        if ($paginated === false) {
            $items = $query->get();
    
            return [
                'data' => $items,
            ];
        }
    
        // pagination
        $perPage = (int) $request->get('per_page', 10);
        $perPage = max(1, min(100, $perPage));
    
        $items = $query->paginate($perPage);
    
        return [
            'data' => $items->items(),
            'pagination' => [
                'total'         => $items->total(),
                'per_page'      => $items->perPage(),
                'current_page'  => $items->currentPage(),
                'last_page'     => $items->lastPage(),
                'from'          => $items->firstItem(),
                'to'            => $items->lastItem(),
            ],
        ];
    }
}     
