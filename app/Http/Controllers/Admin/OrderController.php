<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;
use Yajra\DataTables\Facades\DataTables;

class OrderController extends Controller
{
    public function index(): View
    {
        $columns = Order::tableColumns();
        $orderNoColumn = $this->resolveColumn($columns, [
            'OrderNo',
            'OrderNumber',
            'SalesOrderNo',
            'SO_No',
        ], ['orderno', 'ordernumber']);
        $statusColumn = $this->resolveColumn($columns, [
            'Status',
            'OrderStatus',
            'SOStatus',
        ], ['status']);
        $dateColumn = $this->resolveColumn($columns, [
            'OrderDate',
            'CreatedDate',
            'Date',
            'SODate',
        ], ['date']);
        $statusLookup = $this->statusLookup();
        $statusOptions = !empty($statusLookup['options'])
            ? $statusLookup['options']
            : collect($this->distinctOptions($statusColumn))
                ->map(fn ($value) => ['value' => (string) $value, 'label' => (string) $value])
                ->values()
                ->all();

        return view('admin.order.index', compact(
            'columns',
            'orderNoColumn',
            'statusColumn',
            'dateColumn',
            'statusOptions'
        ));
    }

    public function data(Request $request): JsonResponse
    {
        $columns = Order::tableColumns();
        $idColumn = $this->resolveIdColumn($columns);
        $orderNoColumn = $this->resolveColumn($columns, [
            'OrderNo',
            'OrderNumber',
            'SalesOrderNo',
            'SO_No',
        ], ['orderno', 'ordernumber']);
        $statusColumn = $this->resolveColumn($columns, [
            'Status',
            'OrderStatus',
            'SOStatus',
        ], ['status']);
        $dateColumn = $this->resolveColumn($columns, [
            'OrderDate',
            'CreatedDate',
            'Date',
            'SODate',
        ], ['date']);

        if (empty($columns)) {
            return DataTables::collection(collect())->toJson();
        }

        $statusLookup = $this->statusLookup();
        $statusMap = $statusLookup['map'] ?? [];

        $query = Order::query()->select($columns);
        $this->applyFilters($query, $request, $orderNoColumn, $statusColumn, $dateColumn);

        $dataTable = DataTables::eloquent($query);

        if (!empty($statusColumn) && !empty($statusMap)) {
            $dataTable->editColumn($statusColumn, function (Model $row) use ($statusColumn, $statusMap) {
                $value = (string) ($row->{$statusColumn} ?? '');

                return $statusMap[$value] ?? $value;
            });
        }

        return $dataTable
            ->addColumn('action', function (Model $row) use ($idColumn) {
                if (empty($idColumn) || ! isset($row->{$idColumn})) {
                    return '-';
                }

                $url = route('admin.order.show', ['id' => $row->{$idColumn}]);

                return '<a href="' . e($url) . '" class="btn btn-sm btn-info">View</a>';
            })
            ->rawColumns(['action'])
            ->toJson();
    }

    public function show(string $id): View
    {
        $columns = Order::tableColumns();
        $idColumn = $this->resolveIdColumn($columns);

        abort_if(empty($idColumn), 404);

        $order = Order::query()
            ->select($columns)
            ->where($idColumn, $id)
            ->firstOrFail();

        return view('admin.order.show', compact('order', 'idColumn'));
    }

    public function export(Request $request): StreamedResponse
    {
        $columns = Order::tableColumns();

        $orderNoColumn = $this->resolveColumn($columns, [
            'OrderNo',
            'OrderNumber',
            'SalesOrderNo',
            'SO_No',
        ], ['orderno', 'ordernumber']);
        $statusColumn = $this->resolveColumn($columns, [
            'Status',
            'OrderStatus',
            'SOStatus',
        ], ['status']);
        $dateColumn = $this->resolveColumn($columns, [
            'OrderDate',
            'CreatedDate',
            'Date',
            'SODate',
        ], ['date']);
        $statusLookup = $this->statusLookup();
        $statusMap = $statusLookup['map'] ?? [];

        $query = Order::query()->select($columns);
        $this->applyFilters($query, $request, $orderNoColumn, $statusColumn, $dateColumn);

        $filename = 'orders_' . now()->format('Ymd_His') . '.xls';

        return response()->streamDownload(function () use ($columns, $query, $statusColumn, $statusMap) {
            echo '<html><head><meta charset="UTF-8"></head><body><table border="1"><thead><tr>';
            foreach ($columns as $column) {
                echo '<th>' . htmlspecialchars((string) $column, ENT_QUOTES, 'UTF-8') . '</th>';
            }
            echo '</tr></thead><tbody>';

            $query->chunk(1000, function ($rows) use ($columns, $statusColumn, $statusMap) {
                foreach ($rows as $row) {
                    echo '<tr>';
                    foreach ($columns as $column) {
                        $value = $row->{$column};
                        if (!empty($statusColumn) && strcasecmp((string) $column, (string) $statusColumn) === 0) {
                            $value = $statusMap[(string) $value] ?? $value;
                        }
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

        return Order::query()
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

    private function statusLookup(): array
    {
        $connection = (new Order())->getConnectionName();

        try {
            $columns = Schema::connection($connection)->getColumnListing('SL_OrderStatus');
        } catch (Throwable) {
            return [];
        }

        if (empty($columns)) {
            return [];
        }

        $idColumn = $this->resolveColumn($columns, [
            'Id',
            'ID',
            'StatusId',
            'StatusID',
            'OrderStatusId',
            'OrderStatusID',
        ], ['id']);

        $nameColumn = $this->resolveColumn($columns, [
            'StatusName',
            'Status',
            'OrderStatus',
            'Name',
            'Title',
            'Description',
        ], ['statusname', 'status', 'name', 'title']);

        if (empty($idColumn) || empty($nameColumn)) {
            return [];
        }

        $rows = DB::connection($connection)
            ->table('SL_OrderStatus')
            ->select([$idColumn, $nameColumn])
            ->get();

        $map = [];
        $options = [];

        foreach ($rows as $row) {
            $value = (string) ($row->{$idColumn} ?? '');
            $label = (string) ($row->{$nameColumn} ?? '');

            if ($value === '' || $label === '') {
                continue;
            }

            $map[$value] = $label;
        }

        foreach ($map as $value => $label) {
            $options[] = [
                'value' => $value,
                'label' => $label,
            ];
        }

        usort($options, fn ($a, $b) => strcasecmp($a['label'], $b['label']));

        return [
            'map' => $map,
            'options' => $options,
        ];
    }

    private function applyFilters(
        Builder $query,
        Request $request,
        ?string $orderNoColumn,
        ?string $statusColumn,
        ?string $dateColumn
    ): void {
        $orderNo = trim((string) $request->input('order_no', ''));
        $status = trim((string) $request->input('status', ''));
        $dateRange = trim((string) $request->input('date_range', ''));
        $startDate = trim((string) $request->input('start_date', ''));
        $endDate = trim((string) $request->input('end_date', ''));

        if ($orderNo !== '' && ! empty($orderNoColumn)) {
            $query->where($orderNoColumn, 'like', '%' . $orderNo . '%');
        }

        if ($status !== '' && ! empty($statusColumn)) {
            $query->where($statusColumn, $status);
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
