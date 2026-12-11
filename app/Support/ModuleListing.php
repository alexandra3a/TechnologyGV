<?php

namespace App\Support;

use Illuminate\Http\Request;

class ModuleListing
{
    public static function paginate($query, Request $request, array $columns)
    {
        $term = trim((string) $request->input('search', ''));
        if ($term !== '') {
            $operator = $query->getConnection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';
            $query->where(function ($filter) use ($columns, $term, $operator) {
                foreach ($columns as $column) {
                    $filter->orWhere($column, $operator, '%'.$term.'%');
                }
            });
        }

        return $query->orderByDesc('id')->paginate(10);
    }

    public static function response($records, string $view, array $data)
    {
        // A deletion can leave the current page beyond the last available page.
        if ($records->currentPage() > $records->lastPage()) {
            return response()->json(['state' => 1, 'page' => $records->lastPage()]);
        }

        return response()->json([
            'state' => 1,
            'tabla' => view($view, $data)->render(),
            'paginacion' => $records->links()->render(),
        ]);
    }
}
