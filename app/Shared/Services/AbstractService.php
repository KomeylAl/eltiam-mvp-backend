<?php

namespace App\Shared\Services;

use Closure;
use Illuminate\Support\Facades\DB;

abstract class AbstractService
{
    /**
     * @template TReturn
     *
     * @param  Closure(): TReturn  $callback
     * @return TReturn
     */
    protected function transaction(Closure $callback): mixed
    {
        return DB::transaction($callback);
    }
}
