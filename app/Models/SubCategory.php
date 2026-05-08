<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Throwable;

class SubCategory extends Model
{
    protected $connection = 'sqlsrv';

    protected $table = 'AT_ArticleSubCategory';

    public $timestamps = false;

    protected $guarded = [];

    public static function tableColumns(): array
    {
        try {
            return Schema::connection((new static)->getConnectionName())
                ->getColumnListing((new static)->getTable());
        } catch (Throwable) {
            return [];
        }
    }
}
