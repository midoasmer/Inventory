<?php

namespace App\Http\Resources;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Resources\Json\JsonResource;

abstract class BaseResource extends JsonResource
{
    /**
     * Key used when returning paginated lists.
     * Example: 'items', 'warehouses', ...
     */
    protected static string $collectionKey = 'items';

    /**
     * Wrap a single item.
     */
    public static function item($resource): self
    {
        return new static($resource);
    }

    /**
     * Wrap a paginated list + standard pagination metadata.
     *
     * Shape:
     * [
     *   static::$collectionKey => Resource::collection(...),
     *   'pagination' => PaginationResource(...)
     * ]
     */
    public static function paginate(LengthAwarePaginator $paginator): array
    {
        return [
            static::$collectionKey => static::collection($paginator->getCollection()),
            'pagination' => new PaginationResource($paginator),
        ];
    }
}

