<?php

namespace App\Shared\Providers;

use Illuminate\Support\ServiceProvider;

abstract class AbstractDomainServiceProvider extends ServiceProvider
{
    abstract public function domainName(): string;

    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        //
    }
}
