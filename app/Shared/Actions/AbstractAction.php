<?php

namespace App\Shared\Actions;

abstract class AbstractAction
{
    abstract public function handle(mixed ...$arguments): mixed;

    public function execute(mixed ...$arguments): mixed
    {
        return $this->handle(...$arguments);
    }
}
