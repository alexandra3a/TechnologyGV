<?php

namespace App\Support;

use Illuminate\Http\Request;

class OrderListings
{
    public static function paginate($query, Request $request)
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:200'],
            'termino' => ['nullable', 'string', 'max:200'],
            'page' => ['nullable', 'integer', 'min:1'],
            'estado' => ['nullable', 'integer', 'min:1'],
            'proveedor_id' => ['nullable', 'integer', 'min:1'],
            'desde' => ['nullable', 'date_format:Y-m-d'],
            'hasta' => array_merge(['nullable', 'date_format:Y-m-d'], $request->filled('desde') ? ['after_or_equal:desde'] : []),
            'per_page' => ['nullable', 'integer', 'in:10,25,50'],
        ]);
        if (!empty($filters['estado'])) $query->where('estados_id', $filters['estado']);
        if (!empty($filters['desde'])) $query->whereDate('created_at', '>=', $filters['desde']);
        if (!empty($filters['hasta'])) $query->whereDate('created_at', '<=', $filters['hasta']);
        return $query->orderByDesc('id')->paginate($filters['per_page'] ?? 10)->withQueryString();
    }
}
