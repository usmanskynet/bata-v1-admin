<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Throwable;

class Article extends Model
{
    protected $connection = 'sqlsrv';

    protected $table = 'AT_Article';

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
