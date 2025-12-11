<?php

namespace App\JsonApi\V1;

use LaravelJsonApi\Eloquent\Contracts\Paginator;
use LaravelJsonApi\Eloquent\Pagination\PagePagination;
use LaravelJsonApi\Eloquent\Schema;

abstract class BaseSchema extends Schema
{
    /**
     * Default pagination when client supplies no page parameters.
     */
    protected ?array $defaultPagination = ['number' => 1];

    /**
     * Disable authorization for client credentials (no user context).
     */
    public function authorizable(): bool
    {
        return false;
    }

    /**
     * Get the resource paginator.
     */
    public function pagination(): ?Paginator
    {
        return PagePagination::make();
    }
}
