# Architecture

This document is the single source of truth for backend architecture decisions in this repository.

## Patterns

- **Repository Pattern**: Data access lives in `app/Repositories/`.
- **Service Pattern**: Business logic lives in `app/Services/`.
- **Resource Pattern**: Response shaping lives in `app/Http/Resources/`.

## API Response Envelope

All endpoints return this envelope:

- `success`: boolean
- `message`: string
- `data`: object | array | null

Implementation:

- `App\Traits\ApiResponse::successResponse($message, $data, $status)`
- `App\Traits\ApiResponse::errorResponse($message, $data, $status)`

## Resources

### BaseResource

All API resources SHOULD extend `App\Http\Resources\BaseResource`.

It provides:

- `item($resource)`: wraps a single model into its resource.
- `paginate(LengthAwarePaginator $paginator)`: returns a standard structure:
  - `<collectionKey>`: list of resource items
  - `pagination`: pagination metadata via `PaginationResource`

Each resource defines its list key via:

- `protected static string $collectionKey`

Examples:

- `WarehouseResource` uses `warehouses`
- `InventoryItemResource` uses `items`

### PaginationResource

Pagination metadata MUST be returned via `App\Http\Resources\PaginationResource` with:

- `current_page`
- `last_page`
- `per_page`
- `total`

## Warehouse Inventory Endpoint Filters

Endpoint:

- `GET /api/warehouses/{warehouseId}/inventory`

Supported query params:

- `search` (string): matches inventory item `name` or `sku`
- `min_price` (numeric): minimum item price
- `max_price` (numeric): maximum item price
- `low_stock_only` (boolean): when true, returns items with stock `quantity < 10` in the requested warehouse
- `per_page` (integer): pagination size (default 10)

### Warehouse Inventory Response Convention

On `GET /api/warehouses/{warehouseId}/inventory`, each returned item MUST include:

- `warehouse_quantity`: the quantity of that item in the requested warehouse only.

## Search & Filtering Convention

To keep the API surface small and consistent:

- List endpoints SHOULD accept search/filter query params on the index route.
- We DO NOT create separate `/search` endpoints for the same resource.

Examples:

- `GET /api/warehouses?search=cairo&per_page=10&page=1`
- `GET /api/inventory-items?search=samsung&min_price=1000&max_price=5000&per_page=10&page=1`

### Repository/Service Listing Rule

For each resource, listing logic SHOULD be centralized:

- Repository exposes a single list method: `list(array $filters, int $perPage)`
- Service exposes a single list method: `list*(array $filters, int $perPage)` and may add caching

This avoids maintaining separate `getAll*()` and `search*()` methods.

## Requests (Validation Layer)

- Stock transfer validation MUST live in `app/Http/Requests/StockTransferRequest.php` and must enforce:
  - warehouses and items exist
  - requested quantity is available in the source warehouse

## Events

- Low stock detection is handled by the `Stock` model hooks (`created/updated`) and dispatches `App\Events\LowStockDetected` when `stock.quantity < 10`.
- The listener `App\Listeners\SendLowStockNotification` is registered in `App\Providers\EventServiceProvider`.
- Note: since the listener implements `ShouldQueue`, a queue worker must be running when `QUEUE_CONNECTION` is not `sync`.

