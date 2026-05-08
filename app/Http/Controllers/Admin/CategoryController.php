<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class CategoryController extends Controller
{
    public function index(): View
    {
        $columns = $this->filteredColumns(Category::tableColumns());
        $idColumn = $this->resolveIdColumn($columns);
        $columns = $this->presentColumns($columns, $idColumn);

        return view('admin.category.index', compact('columns', 'idColumn'));
    }

    public function data(Request $request): JsonResponse
    {
        $columns = $this->filteredColumns(Category::tableColumns());

        if (empty($columns)) {
            return DataTables::collection(collect())->toJson();
        }

        $query = Category::query()->select($columns);

        return DataTables::eloquent($query)->toJson();
    }

    public function subCategoryIndex(): View
    {
        $columns = $this->filteredColumns(SubCategory::tableColumns());
        $idColumn = $this->resolveIdColumn($columns);
        $columns = $this->presentColumns($columns, $idColumn);

        return view('admin.sub-category.index', compact('columns', 'idColumn'));
    }

    public function subCategoryData(Request $request): JsonResponse
    {
        $columns = $this->filteredColumns(SubCategory::tableColumns());

        if (empty($columns)) {
            return DataTables::collection(collect())->toJson();
        }

        $query = SubCategory::query()->select($columns);

        return DataTables::eloquent($query)->toJson();
    }

    private function filteredColumns(array $columns): array
    {
        $excluded = [
            'modifieddate',
            'modified_date',
            'modifiedby',
            'modified_by',
            'modifydate',
            'modify_date',
            'modifyby',
            'modify_by',
            'modifidedate',
            'modifide_date',
            'modifideby',
            'modifide_by',
        ];

        $filtered = array_values(array_filter($columns, function ($column) use ($excluded) {
            return ! in_array(strtolower((string) $column), $excluded, true);
        }));

        return $filtered;
    }

    private function resolveIdColumn(array $columns): ?string
    {
        foreach ($columns as $column) {
            if (strtolower((string) $column) === 'id') {
                return (string) $column;
            }
        }

        foreach ($columns as $column) {
            if (preg_match('/id$/i', (string) $column) === 1) {
                return (string) $column;
            }
        }

        return null;
    }

    private function presentColumns(array $columns, ?string $idColumn): array
    {
        if (empty($idColumn)) {
            return $columns;
        }

        $remaining = array_values(array_filter($columns, function ($column) use ($idColumn) {
            return strcasecmp((string) $column, (string) $idColumn) !== 0;
        }));

        array_unshift($remaining, $idColumn);

        return $remaining;
    }
}
