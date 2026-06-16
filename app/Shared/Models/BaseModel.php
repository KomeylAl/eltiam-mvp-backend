<?php

namespace App\Shared\Models;

use Illuminate\Database\Eloquent\Model;

abstract class BaseModel extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [];
    }
}
