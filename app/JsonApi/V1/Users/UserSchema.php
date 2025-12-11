<?php

namespace App\JsonApi\V1\Users;

use App\JsonApi\Filters\WhereField;
use App\JsonApi\V1\BaseSchema;
use App\Models\User;
use LaravelJsonApi\Eloquent\Fields\Boolean;
use LaravelJsonApi\Eloquent\Fields\DateTime;
use LaravelJsonApi\Eloquent\Fields\ID;
use LaravelJsonApi\Eloquent\Fields\Number;
use LaravelJsonApi\Eloquent\Fields\Relations\BelongsTo;
use LaravelJsonApi\Eloquent\Fields\Str;
use LaravelJsonApi\Eloquent\Filters\Where;
use LaravelJsonApi\Eloquent\Filters\WhereIdIn;

class UserSchema extends BaseSchema
{
    /**
     * The model the schema corresponds to.
     */
    public static string $model = User::class;

    /**
     * Get the resource fields.
     */
    public function fields(): array
    {
        return [
            ID::make(),
            Str::make('name')->sortable(),
            Str::make('email')->sortable(),
            Str::make('password')->hidden(),
            DateTime::make('hireDate')->sortable(),
            Str::make('department')->sortable(),
            Boolean::make('onboarded')->sortable(),
            Number::make('score')->sortable(),
            BelongsTo::make('company')->type('companies'),
            DateTime::make('createdAt')->sortable()->readOnly(),
            DateTime::make('updatedAt')->sortable()->readOnly(),
        ];
    }

    /**
     * Get the resource filters.
     */
    public function filters(): array
    {
        return [
            WhereIdIn::make($this),
            WhereField::make('name'),
            WhereField::make('email'),
            WhereField::make('hireDate'),
            WhereField::make('department'),
            WhereField::make('onboarded'),
            WhereField::make('score'),
        ];
    }
}
