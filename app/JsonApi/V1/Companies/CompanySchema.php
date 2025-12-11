<?php

namespace App\JsonApi\V1\Companies;

use App\JsonApi\Filters\WhereField;
use App\JsonApi\V1\BaseSchema;
use App\Models\Company;
use LaravelJsonApi\Eloquent\Fields\DateTime;
use LaravelJsonApi\Eloquent\Fields\ID;
use LaravelJsonApi\Eloquent\Fields\Relations\HasMany;
use LaravelJsonApi\Eloquent\Fields\Str;
use LaravelJsonApi\Eloquent\Filters\WhereIdIn;

class CompanySchema extends BaseSchema
{
    /**
     * The model the schema corresponds to.
     */
    public static string $model = Company::class;

    /**
     * Get the resource fields.
     *
     * @return array
     */
    public function fields(): array
    {
        return [
            ID::make(),
            Str::make('name')->sortable(),
            Str::make('address')->sortable(),
            HasMany::make('users')->type('users')->canCount(),
            DateTime::make('createdAt')->sortable()->readOnly(),
            DateTime::make('updatedAt')->sortable()->readOnly(),
        ];
    }

    /**
     * Get the resource filters.
     *
     * @return array
     */
    public function filters(): array
    {
        return [
            WhereIdIn::make($this),
            WhereField::make('name', 'name'),
            WhereField::make('address', 'address'),
        ];
    }
}
