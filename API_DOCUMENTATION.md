# Inventory Management System API Documentation

## Overview

This API provides comprehensive inventory management functionality including warehouses, inventory items, stock management, and transfer operations.

## Base URL
```
http://localhost:8000/api
```

## Authentication

All API endpoints require authentication using Laravel Sanctum. Include the Bearer token in the Authorization header:

```
Authorization: Bearer {your-token}
```

## Endpoints

### Authentication

#### Login
```http
POST /api/login
```

**Request Body:**
```json
{
    "email": "user@example.com",
    "password": "password"
}
```

**Response:**
```json
{
    "success": true,
    "message": "Login successful",
    "data": {
        "user": {
            "id": 1,
            "name": "Test User",
            "email": "user@example.com"
        },
        "token": "1|abc123...",
        "token_type": "Bearer"
    }
}
```

#### Logout
```http
POST /api/logout
```

**Headers:**
```
Authorization: Bearer {token}
```

**Response:**
```json
{
    "success": true,
    "message": "Logout successful",
    "data": []
}
```

### Warehouses

#### Get All Warehouses
```http
GET /api/warehouses
```

**Query Parameters:**
- `search` (optional): Search term for name or location
- `per_page` (optional): Number of items per page (default: 10)
- `page` (optional): Page number

**Response:**
```json
{
    "success": true,
    "message": "Warehouses retrieved successfully",
    "data": {
        "warehouses": [
            {
                "id": 1,
                "name": "Main Warehouse Cairo",
                "location": "New Cairo, Industrial Zone",
                "total_inventory_count": 150,
                "created_at": "2025-08-06T19:15:12.000000Z",
                "updated_at": "2025-08-06T19:15:12.000000Z"
            }
        ],
        "pagination": {
            "current_page": 1,
            "last_page": 1,
            "per_page": 10,
            "total": 1
        }
    }
}
```

#### Get Warehouse by ID
```http
GET /api/warehouses/{id}
```

**Response:**
```json
{
    "success": true,
    "message": "Warehouse retrieved successfully",
    "data": {
        "warehouse": {
            "id": 1,
            "name": "Main Warehouse Cairo",
            "location": "New Cairo, Industrial Zone",
            "total_inventory_count": 150,
            "created_at": "2025-08-06T19:15:12.000000Z",
            "updated_at": "2025-08-06T19:15:12.000000Z"
        }
    }
}
```

#### Create Warehouse
```http
POST /api/warehouses
```

**Request Body:**
```json
{
    "name": "New Warehouse",
    "location": "Cairo, Egypt"
}
```

**Response:**
```json
{
    "success": true,
    "message": "Warehouse created successfully",
    "data": {
        "warehouse": {
            "id": 2,
            "name": "New Warehouse",
            "location": "Cairo, Egypt",
            "total_inventory_count": 0,
            "created_at": "2025-08-06T19:15:12.000000Z",
            "updated_at": "2025-08-06T19:15:12.000000Z"
        }
    }
}
```

#### Update Warehouse
```http
PUT /api/warehouses/{id}
```

**Request Body:**
```json
{
    "name": "Updated Warehouse Name",
    "location": "Updated Location"
}
```

**Response:**
```json
{
    "success": true,
    "message": "Warehouse updated successfully",
    "data": {
        "warehouse": {
            "id": 1,
            "name": "Updated Warehouse Name",
            "location": "Updated Location",
            "total_inventory_count": 150,
            "created_at": "2025-08-06T19:15:12.000000Z",
            "updated_at": "2025-08-06T19:15:12.000000Z"
        }
    }
}
```

#### Delete Warehouse
```http
DELETE /api/warehouses/{id}
```

**Response:**
```json
{
    "success": true,
    "message": "Warehouse deleted successfully",
    "data": null
}
```

### Inventory Items

#### Get All Inventory Items
```http
GET /api/inventory-items
```

**Query Parameters:**
- `search` (optional): Search term (matches item name or SKU)
- `min_price` (optional): Minimum price filter
- `max_price` (optional): Maximum price filter
- `per_page` (optional): Number of items per page (default: 10)
- `page` (optional): Page number

**Response:**
```json
{
    "success": true,
    "message": "Inventory items retrieved successfully",
    "data": {
        "items": [
            {
                "id": 1,
                "name": "Samsung Galaxy S23 Phone",
                "sku": "PHN-SAMS-S23",
                "price": 15000.00,
                "total_stocks": 50,
                "created_at": "2025-08-06T19:15:12.000000Z",
                "updated_at": "2025-08-06T19:15:12.000000Z"
            }
        ],
        "pagination": {
            "current_page": 1,
            "last_page": 1,
            "per_page": 10,
            "total": 1
        }
    }
}
```

#### Get Inventory Item by ID
```http
GET /api/inventory-items/{id}
```

**Response:**
```json
{
    "success": true,
    "message": "Inventory item retrieved successfully",
    "data": {
        "id": 1,
        "name": "Samsung Galaxy S23 Phone",
        "sku": "PHN-SAMS-S23",
        "price": 15000.00,
        "total_stocks": 50,
        "created_at": "2025-08-06T19:15:12.000000Z",
        "updated_at": "2025-08-06T19:15:12.000000Z"
    }
}
```

#### Create Inventory Item
```http
POST /api/inventory-items
```

**Request Body:**
```json
{
    "name": "New Product",
    "sku": "PROD-001",
    "price": 100.00
}
```

**Response:**
```json
{
    "success": true,
    "message": "Inventory item created successfully",
    "data": {
        "id": 2,
        "name": "New Product",
        "sku": "PROD-001",
        "price": 100.00,
        "total_stocks": 0,
        "created_at": "2025-08-06T19:15:12.000000Z",
        "updated_at": "2025-08-06T19:15:12.000000Z"
    }
}
```

#### Update Inventory Item
```http
PUT /api/inventory-items/{id}
```

**Request Body:**
```json
{
    "name": "Updated Product Name",
    "sku": "PROD-001-UPDATED",
    "price": 150.00
}
```

**Response:**
```json
{
    "success": true,
    "message": "Inventory item updated successfully",
    "data": {
        "id": 2,
        "name": "Updated Product Name",
        "sku": "PROD-001-UPDATED",
        "price": 150.00,
        "total_stocks": 0,
        "created_at": "2025-08-06T19:15:12.000000Z",
        "updated_at": "2025-08-06T19:15:12.000000Z"
    }
}
```

#### Delete Inventory Item
```http
DELETE /api/inventory-items/{id}
```

**Response:**
```json
{
    "success": true,
    "message": "Inventory item deleted successfully",
    "data": []
}
```

### Stock Management

#### Add Stock
```http
POST /api/stocks/add
```

**Request Body:**
```json
{
    "warehouse_id": 1,
    "inventory_item_id": 1,
    "quantity": 50
}
```

**Response:**
```json
{
    "success": true,
    "message": "Stock added successfully",
    "data": []
}
```

#### Transfer Stock
```http
POST /api/stock-transfers
```

**Request Body:**
```json
{
    "from_warehouse_id": 1,
    "to_warehouse_id": 2,
    "inventory_item_id": 1,
    "quantity": 20
}
```

**Response:**
```json
{
    "success": true,
    "message": "Stock transferred successfully",
    "data": []
}
```

### Warehouse-Specific Endpoints

#### Get Warehouse Inventory
```http
GET /api/warehouses/{warehouse_id}/inventory
```

**Query Parameters:**
- `search` (optional): Search term (matches item name or SKU)
- `min_price` (optional): Minimum price filter
- `max_price` (optional): Maximum price filter
- `low_stock_only` (optional): Show only low stock items in this warehouse (quantity < 10)
- `per_page` (optional): Number of items per page

**Response:**
```json
{
    "success": true,
    "message": "Warehouse inventory retrieved successfully",
    "data": {
        "items": [
            {
                "id": 1,
                "name": "Product Name",
                "sku": "PROD-001",
                "price": 100.00,
                "total_stocks": 30,
                "warehouse_quantity": 30
            }
        ],
        "pagination": {
            "current_page": 1,
            "last_page": 1,
            "per_page": 10,
            "total": 1
        }
    }
}
```

## Error Responses

### Validation Error (422)
```json
{
    "success": false,
    "message": "The given data was invalid.",
    "data": {
        "errors": {
            "name": ["The name field is required."],
            "email": ["The email field must be a valid email address."]
        }
    }
}
```

### Not Found Error (404)
```json
{
    "success": false,
    "message": "Warehouse not found",
    "data": null
}
```

### Unauthorized Error (401)
```json
{
    "success": false,
    "message": "Unauthorized access",
    "data": null
}
```

### Insufficient Stock Error (400)
```json
{
    "success": false,
    "message": "Insufficient stock. Available: 50, Requested: 100",
    "data": null
}
```

### Server Error (500)
```json
{
    "success": false,
    "message": "An error occurred while processing your request",
    "data": null
}
```

## Rate Limiting

The API implements rate limiting to prevent abuse:
- **Authentication endpoints**: 5 requests per minute
- **Other endpoints**: 60 requests per minute

## Pagination

All list endpoints support pagination with the following parameters:
- `page`: Page number (default: 1)
- `per_page`: Items per page (default: 10, max: 100)

## Caching

The API implements caching for better performance:
- **Inventory items**: 5 minutes cache
- **Warehouse data**: 5 minutes cache
- **Search results**: 5 minutes cache

## Events

The system triggers events for important actions:
- **LowStockDetected**: Fired when stock quantity falls below 10
- **StockTransferred**: Fired when stock is transferred between warehouses

## Testing

Run the test suite to ensure API functionality:

```bash
# Run all tests
php artisan test

# Run specific test suites
php artisan test --filter="StockServiceTest"
php artisan test --filter="StockTransferTest"
php artisan test --filter="LowStockEventTest"
```

## Postman Collection

This documentation is compatible with a standard Postman setup using variables:

- `base_url`: e.g. `http://localhost:8000`
- `token`: Bearer token returned by `POST /api/login`

Recommended flow:

1. Call `POST /api/login` and copy the `data.token`
2. Set Postman header on all protected endpoints:
   - `Authorization: Bearer {{token}}`

## Support

For API support and questions:
- **Email**: support@inventory.com
- **Documentation**: https://docs.inventory.com
- **GitHub**: https://github.com/inventory/api 