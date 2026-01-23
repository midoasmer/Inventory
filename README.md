# Inventory Management System API

A comprehensive Laravel-based inventory management system with warehouse management, stock tracking, and transfer capabilities.

##  Features

### Core Functionality
- **Warehouse Management**: CRUD operations for warehouses
- **Inventory Items**: Complete inventory item management with SKU tracking
- **Stock Management**: Add, transfer, and track stock quantities
- **Search & Filtering**: Advanced search with price range filtering
- **Low Stock Alerts**: Automatic detection and notifications for low-stock items
- **Pagination**: Efficient pagination for all list endpoints
- **Caching**: Performance optimization with intelligent caching

### Authentication & Security
- **Laravel Sanctum**: Token-based API authentication
- **Middleware Protection**: Secure API endpoints
- **Validation**: Comprehensive request validation
- **Error Handling**: Structured error responses

### Architecture
- **Repository Pattern**: Clean data access layer
- **Service Pattern**: Business logic separation
- **Resource Pattern**: Consistent API responses
- **Event System**: Low stock detection and notifications

##  Requirements

- PHP 8.1+
- Laravel 11.x
- MySQL/PostgresSQL/SQLite
- Composer

##  Installation

### 1. Clone the repository
```bash
git clone https://github.com/your-username/inventory-management.git
cd inventory-management
```

### 2. Install dependencies
```bash
composer install
```

### 3. Environment setup
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Database configuration
Update your `.env` file with database credentials:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inventory_db
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Run migrations
```bash
php artisan migrate
```

### 6. Seed the database (optional)
```bash
php artisan db:seed
```

### 7. run queue for background events
```bash
php artisan queue:work
```

### 8. Start the development server
```bash
php artisan serve
```

##  Configuration

### API Authentication
The API uses Laravel Sanctum for authentication. Users can log in and receive a token for API access.

### Caching
The system implements caching for:
- Inventory items (5 minutes)
- Warehouse data (5 minutes)
- Search results (5 minutes)

### Events
The system triggers events for:
- **LowStockDetected**: When the stock quantity falls below 10
- **StockTransferred**: When stock is transferred between warehouses

## API Documentation

### Base URL
```
http://localhost:8000/api
```

### Authentication
All endpoints (except login) require authentication:
```
Authorization: Bearer {your-token}
```

### Key Endpoints

#### Authentication
- `POST /api/login` - User login
- `POST /api/logout` - User logout

#### Warehouses
- `GET /api/warehouses` - Get all warehouses (supports: search, per_page, page)
- `GET /api/warehouses/{id}` - Get warehouse by ID
- `POST /api/warehouses` - Create warehouse
- `PUT /api/warehouses/{id}` - Update warehouse
- `DELETE /api/warehouses/{id}` - Delete warehouse

#### Inventory Items
- `GET /api/inventory-items` - Get all inventory items (supports: search, min_price, max_price, per_page, page)
- `GET /api/inventory-items/{id}` - Get item by ID
- `POST /api/inventory-items` - Create inventory item
- `PUT /api/inventory-items/{id}` - Update inventory item
- `DELETE /api/inventory-items/{id}` - Delete inventory item


#### Stock Management
- `POST /api/stocks/add` - Add stock to warehouse
- `POST /api/stock-transfers` - Transfer stock between warehouses
- `GET /api/warehouses/{id}/inventory` - Get warehouse inventory (supports: search, min_price, max_price, low_stock_only, per_page)

For complete API documentation, see [API_DOCUMENTATION.md](API_DOCUMENTATION.md)



##  Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   ├── WarehouseController.php
│   │   ├── InventoryItemController.php
│   │   └── StockController.php
│   ├── Middleware/
│   │   └── ApiAuthentication.php
│   ├── Requests/
│   │   ├── LoginRequest.php
│   │   ├── WarehouseRequest.php
│   │   ├── InventoryItemRequest.php
│   │   └── StockRequest.php
│   └── Resources/
│       ├── UserResource.php
│       ├── WarehouseResource.php
│       ├── InventoryItemResource.php
│       └── StockResource.php
├── Models/
│   ├── User.php
│   ├── Warehouse.php
│   ├── InventoryItem.php
│   └── Stock.php
├── Repositories/
│   ├── WarehouseRepository.php
│   └── InventoryItemRepository.php
├── Services/
│   ├── WarehouseService.php
│   ├── InventoryItemService.php
│   └── StockService.php
├── Events/
│   └── LowStockDetected.php
├── Listeners/
│   └── SendLowStockNotification.php
└── Traits/
    └── ApiResponse.php
```

##  Database Schema

### Tables
- **users**: User authentication and management
- **warehouses**: Warehouse information
- **inventory_items**: Product catalog
- **stocks**: Stock quantities per warehouse
---

