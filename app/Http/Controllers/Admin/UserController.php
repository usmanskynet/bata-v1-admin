<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppUser;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    public function index(): View
    {
        $columns = AppUser::tableColumns();

        return view('admin.user.index', compact('columns'));
    }

    public function data(Request $request): JsonResponse
    {
        $columns = AppUser::tableColumns();

        if (empty($columns)) {
            return DataTables::collection(collect())->toJson();
        }

        $query = AppUser::query()->select($columns);

        return DataTables::eloquent($query)->toJson();
    }
}
