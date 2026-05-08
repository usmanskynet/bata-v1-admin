<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Yajra\DataTables\Facades\DataTables;

class ArticleController extends Controller
{
    public function index(): View
    {
        $columns = Article::tableColumns();
        $articleNoColumn = $this->resolveColumn($columns, [
            'ArticleNo',
            'ArticleNumber',
            'ArtNo',
            'Article_No',
        ], ['articleno', 'articlenumber']);
        $categoryColumn = $this->resolveCategoryColumn($columns);
        $articleProfileColumn = $this->resolveColumn($columns, [
            'ArticleProfile',
            'articleprofile',
            'Article_Profile',
        ], ['articleprofile']);
        $activeAppColumn = $this->resolveColumn($columns, [
            'isActiveapp',
            'IsActiveapp',
            'IsActiveApp',
            'is_active_app',
        ], ['isactiveapp', 'activeapp']);
        $dateColumn = $this->resolveColumn($columns, [
            'CreatedDate',
            'ArticleDate',
            'PublishDate',
            'Date',
        ], ['date']);
        $categoryOptions = $this->distinctOptions($categoryColumn);
        $articleProfileOptions = $this->distinctOptions($articleProfileColumn);
        $activeAppOptions = ['0', '1'];

        return view('admin.article.index', compact(
            'columns',
            'articleNoColumn',
            'categoryColumn',
            'articleProfileColumn',
            'activeAppColumn',
            'dateColumn',
            'categoryOptions',
            'articleProfileOptions',
            'activeAppOptions'
        ));
    }

    public function data(Request $request): JsonResponse
    {
        $columns = Article::tableColumns();
        $idColumn = $this->resolveIdColumn($columns);

        if (empty($columns)) {
            return DataTables::collection(collect())->toJson();
        }

        $articleNoColumn = $this->resolveColumn($columns, [
            'ArticleNo',
            'ArticleNumber',
            'ArtNo',
            'Article_No',
        ], ['articleno', 'articlenumber']);
        $categoryColumn = $this->resolveCategoryColumn($columns);
        $articleProfileColumn = $this->resolveColumn($columns, [
            'ArticleProfile',
            'articleprofile',
            'Article_Profile',
        ], ['articleprofile']);
        $activeAppColumn = $this->resolveColumn($columns, [
            'isActiveapp',
            'IsActiveapp',
            'IsActiveApp',
            'is_active_app',
        ], ['isactiveapp', 'activeapp']);
        $dateColumn = $this->resolveColumn($columns, [
            'CreatedDate',
            'ArticleDate',
            'PublishDate',
            'Date',
        ], ['date']);

        $query = Article::query()->select($columns);

        $this->applyFilters($query, $request, $articleNoColumn, $categoryColumn, $articleProfileColumn, $activeAppColumn, $dateColumn);

        return DataTables::eloquent($query)
            ->addColumn('action', function (Model $row) use ($idColumn) {
                if (empty($idColumn) || ! isset($row->{$idColumn})) {
                    return '-';
                }

                $url = route('admin.article.show', ['id' => $row->{$idColumn}]);

                return '<a href="' . e($url) . '" class="btn btn-sm btn-info">View</a>';
            })
            ->rawColumns(['action'])
            ->toJson();
    }

    public function show(string $id): View
    {
        $columns = Article::tableColumns();
        $idColumn = $this->resolveIdColumn($columns);

        abort_if(empty($idColumn), 404);

        $article = Article::query()
            ->select($columns)
            ->where($idColumn, $id)
            ->firstOrFail();

        return view('admin.article.show', compact('article', 'idColumn'));
    }

    public function export(Request $request): StreamedResponse
    {
        $columns = Article::tableColumns();

        $articleNoColumn = $this->resolveColumn($columns, [
            'ArticleNo',
            'ArticleNumber',
            'ArtNo',
            'Article_No',
        ], ['articleno', 'articlenumber']);
        $categoryColumn = $this->resolveCategoryColumn($columns);
        $articleProfileColumn = $this->resolveColumn($columns, [
            'ArticleProfile',
            'articleprofile',
            'Article_Profile',
        ], ['articleprofile']);
        $activeAppColumn = $this->resolveColumn($columns, [
            'isActiveapp',
            'IsActiveapp',
            'IsActiveApp',
            'is_active_app',
        ], ['isactiveapp', 'activeapp']);
        $dateColumn = $this->resolveColumn($columns, [
            'CreatedDate',
            'ArticleDate',
            'PublishDate',
            'Date',
        ], ['date']);

        $query = Article::query()->select($columns);
        $this->applyFilters($query, $request, $articleNoColumn, $categoryColumn, $articleProfileColumn, $activeAppColumn, $dateColumn);

        $filename = 'articles_' . now()->format('Ymd_His') . '.xls';

        return response()->streamDownload(function () use ($columns, $query) {
            echo '<html><head><meta charset="UTF-8"></head><body><table border="1"><thead><tr>';
            foreach ($columns as $column) {
                echo '<th>' . htmlspecialchars((string) $column, ENT_QUOTES, 'UTF-8') . '</th>';
            }
            echo '</tr></thead><tbody>';

            $query->chunk(1000, function ($rows) use ($columns) {
                foreach ($rows as $row) {
                    echo '<tr>';
                    foreach ($columns as $column) {
                        $value = $row->{$column};
                        $text = $value === null ? '' : (string) $value;
                        echo '<td>' . htmlspecialchars($text, ENT_QUOTES, 'UTF-8') . '</td>';
                    }
                    echo '</tr>';
                }
            });

            echo '</tbody></table></body></html>';
        }, $filename, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
        ]);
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

    private function resolveColumn(array $columns, array $priorityNames, array $normalizedMatches = []): ?string
    {
        foreach ($priorityNames as $name) {
            foreach ($columns as $column) {
                if (strcasecmp((string) $column, $name) === 0) {
                    return (string) $column;
                }
            }
        }

        foreach ($columns as $column) {
            $normalized = strtolower(preg_replace('/[^a-z0-9]/i', '', (string) $column));
            foreach ($normalizedMatches as $match) {
                if (str_contains($normalized, strtolower($match))) {
                    return (string) $column;
                }
            }
        }

        return null;
    }

    private function distinctOptions(?string $column): array
    {
        if (empty($column)) {
            return [];
        }

        return Article::query()
            ->whereNotNull($column)
            ->where($column, '<>', '')
            ->distinct()
            ->orderBy($column)
            ->limit(200)
            ->pluck($column)
            ->map(fn ($value) => (string) $value)
            ->values()
            ->all();
    }

    private function resolveCategoryColumn(array $columns): ?string
    {
        $priorityNames = [
            'Category',
            'CategoryName',
            'CategoryId',
            'CategoryID',
            'ArticleCategoryId',
            'ArticleCategoryID',
        ];

        foreach ($priorityNames as $name) {
            foreach ($columns as $column) {
                if (strcasecmp((string) $column, $name) === 0) {
                    return (string) $column;
                }
            }
        }

        foreach ($columns as $column) {
            $normalized = strtolower(preg_replace('/[^a-z0-9]/i', '', (string) $column));
            if (!str_contains($normalized, 'category')) {
                continue;
            }

            if (str_contains($normalized, 'subcategory')) {
                continue;
            }

            return (string) $column;
        }

        return null;
    }

    private function applyFilters(
        Builder $query,
        Request $request,
        ?string $articleNoColumn,
        ?string $categoryColumn,
        ?string $articleProfileColumn,
        ?string $activeAppColumn,
        ?string $dateColumn
    ): void {
        $articleNo = trim((string) $request->input('article_no', ''));
        $category = trim((string) $request->input('category', ''));
        $articleProfile = trim((string) $request->input('article_profile', ''));
        $activeApp = trim((string) $request->input('is_active_app', ''));
        $dateRange = trim((string) $request->input('date_range', ''));
        $startDate = trim((string) $request->input('start_date', ''));
        $endDate = trim((string) $request->input('end_date', ''));

        if ($articleNo !== '' && ! empty($articleNoColumn)) {
            $query->where($articleNoColumn, 'like', '%' . $articleNo . '%');
        }

        if ($category !== '' && ! empty($categoryColumn)) {
            $query->where($categoryColumn, $category);
        }

        if ($articleProfile !== '' && ! empty($articleProfileColumn)) {
            $query->where($articleProfileColumn, $articleProfile);
        }

        if ($activeApp !== '' && ! empty($activeAppColumn) && in_array($activeApp, ['0', '1'], true)) {
            $query->where($activeAppColumn, (int) $activeApp);
        }

        if (empty($dateColumn)) {
            return;
        }

        $today = Carbon::today();

        if ($dateRange === 'today') {
            $query->whereDate($dateColumn, $today);
            return;
        }

        if ($dateRange === 'week') {
            $query->whereBetween($dateColumn, [$today->copy()->startOfWeek(), $today->copy()->endOfWeek()]);
            return;
        }

        if ($dateRange === 'month') {
            $query->whereBetween($dateColumn, [$today->copy()->startOfMonth(), $today->copy()->endOfMonth()]);
            return;
        }

        $start = $this->parseDateSafe($startDate)?->startOfDay();
        $end = $this->parseDateSafe($endDate)?->endOfDay();

        if ($start && $end) {
            $query->whereBetween($dateColumn, [$start, $end]);
            return;
        }

        if ($start) {
            $query->where($dateColumn, '>=', $start);
        }

        if ($end) {
            $query->where($dateColumn, '<=', $end);
        }
    }

    private function parseDateSafe(string $value): ?Carbon
    {
        if ($value === '') {
            return null;
        }

        try {
            return Carbon::parse($value);
        } catch (\Throwable) {
            return null;
        }
    }
}
