<?php

namespace App\JsonApi\Filters;

use LaravelJsonApi\Core\Support\Str;
use LaravelJsonApi\Eloquent\Contracts\Filter;
use LaravelJsonApi\Eloquent\Filters\Concerns\DeserializesValue;

class WhereField implements Filter
{
    use DeserializesValue;

    private string $name;
    private string $column;

    private array $operators = [
        'eq'  => '=',
        'neq' => '!=',
        'gt'  => '>',
        'gte' => '>=',
        'lt'  => '<',
        'lte' => '<=',
    ];

    public static function make(string $name, ?string $column = null): self
    {
        return new self($name, $column);
    }

    public function __construct(string $name, ?string $column = null)
    {
        $this->name = $name;
        $this->column = $column ?? Str::underscore($name);
    }

    public function key(): string
    {
        return $this->name;
    }

    public function isSingular(): bool
    {
        return false;
    }

    public function apply($query, mixed $value)
    {
        if (! is_array($value)) {
            // Simple equality: filter[field]=value
            $query->where($this->column, '=', $value);

            return $query;
        }

        foreach ($value as $operator => $filterValue) {
            if ($operator === 'in') {
                $values = array_map('trim', explode(',', $filterValue));
                $query->whereIn($this->column, $values);
            } elseif ($operator === 'nin') {
                $values = array_map('trim', explode(',', $filterValue));
                $query->whereNotIn($this->column, $values);
            } elseif ($operator === 'null') {
                $query->whereNull($this->column);
            } elseif ($operator === 'notnull') {
                $query->whereNotNull($this->column);
            } elseif ($operator === 'like') {
                $query->where($this->column, 'LIKE', $this->prepareLikeValue($filterValue));
            } elseif (isset($this->operators[$operator])) {
                $query->where($this->column, $this->operators[$operator], $filterValue);
            }
        }

        return $query;
    }

    /**
     * Prepare the LIKE value, auto-wrapping with wildcards if none provided.
     */
    private function prepareLikeValue(string $value): string
    {
        // If the value already contains wildcards, use as-is
        if (str_contains($value, '%') || str_contains($value, '_')) {
            return $value;
        }

        // Otherwise, wrap with % for "contains" behavior
        return '%' . $value . '%';
    }
}
