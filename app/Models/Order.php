<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Throwable;

class Order extends Model
{
    protected $connection = 'sqlsrv';

    protected $table = 'SL_SalesOrder';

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
