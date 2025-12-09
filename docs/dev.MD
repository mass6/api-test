# Development Progress

## Initial Setup (b83bd0f)
- Fresh Laravel 12 installation with PHP 8.2+
- Vite for frontend asset bundling
- Tailwind CSS v4 for styling
- MySQL as the default database

## Updates to .gitignore (aa82855)
- Added `/.claude` directory to .gitignore

## Database Seeder Update (c29640a)
- Modified `DatabaseSeeder` to create 20 users using the factory instead of a single hardcoded test user

## Laravel Passport Integration (f6de35e)
- Installed Laravel Passport v13.4.1 for API authentication
- Configured **client credentials grant** for machine-to-machine API access
- Created OAuth migrations:
  - `oauth_auth_codes`
  - `oauth_access_tokens`
  - `oauth_refresh_tokens`
  - `oauth_clients`
  - `oauth_device_codes`
- Added `config/passport.php` configuration
- Updated `config/auth.php` with Passport API guard
- Created `ExampleController` in `app/Http/Controllers/Api/` with sample endpoints
- Added protected API routes in `routes/api.php` using `CheckToken` middleware
- Created `PassportClientSeeder` for generating test OAuth clients
- Added `PASSPORT_SETUP.md` documentation
- Created Postman collection (`postman_collection.json`) for API testing
- Configured access tokens to expire after 1 year in `AppServiceProvider`

## User API Resource (Current Branch: setup-scribe)
- Created `UserController` in `app/Http/Controllers/Api/` with full CRUD operations:
  - `GET /api/users` - List users (paginated, supports `per_page` query param)
  - `POST /api/users` - Create user (requires name, email, password)
  - `GET /api/users/{user}` - Get single user
  - `PATCH /api/users/{user}` - Update user (all fields optional)
  - `DELETE /api/users/{user}` - Delete user (returns 204)
- Added `Route::apiResource('users', UserController::class)` to `routes/api.php`
- Validation includes:
  - Email uniqueness (with ignore on update)
  - Password strength using Laravel's `Password::defaults()`
  - Passwords are automatically hashed
- Sensitive fields (`password`, `remember_token`) hidden in JSON responses
- Updated Postman collection with Users folder containing all 5 endpoints
- Updated Postman `base_url` to `http://api-test.test`

## Laravel Telescope Integration
- Installed Laravel Telescope v5.15 for debugging and introspection
- Published `TelescopeServiceProvider` to `app/Providers/TelescopeServiceProvider.php`
- Published configuration to `config/telescope.php`
- Created migration for `telescope_entries` table
- Dashboard accessible at `/telescope` (local environment only by default)
- Features:
  - Request/response monitoring
  - Database query logging
  - Exception tracking
  - Job/queue monitoring
  - Scheduled task monitoring
  - Cache operations
  - Log entries
- Configuration:
  - Local environment: Records all entries
  - Production: Only records exceptions, failed requests/jobs, scheduled tasks, and monitored tags
  - Sensitive data (tokens, cookies) hidden in non-local environments
- Useful commands:
  - `php artisan telescope:clear` - Clear all entries
  - `php artisan telescope:prune` - Prune old entries (default: 24 hours)

## Laravel JSON:API Integration (Current Branch: json-api)
- Installed `laravel-json-api/laravel` v5.1 for JSON:API specification compliance
- Installed `laravel-json-api/testing` v3.1 (dev) for testing utilities
- Published `config/jsonapi.php` configuration file

### Server Setup
- Created JSON:API v1 server at `app/JsonApi/V1/Server.php`
- Base URI: `/api/v1`
- Registered server in `config/jsonapi.php`

### Exception Handling
- Configured `bootstrap/app.php` with JSON:API exception rendering
- Added `JsonApiException` to non-reportable exceptions
- All API errors now return JSON:API compliant error responses

### User Resource (JSON:API Format)
- Created `UserSchema` at `app/JsonApi/V1/Users/UserSchema.php`:
  - Fields: `id`, `name`, `email`, `password` (hidden), `createdAt`, `updatedAt`
  - Sortable: `name`, `email`, `createdAt`, `updatedAt`
  - Filters: `id` (WhereIdIn), `email` (Where)
  - Pagination: PagePagination
  - Authorization disabled (`authorizable(): false`) for client credentials compatibility
- Created `UserRequest` at `app/JsonApi/V1/Users/UserRequest.php`:
  - Validates `name`, `email`, `password` on create/update
  - Email uniqueness with ignore on update
  - Password required on create, optional on update

### API Routes
- Refactored `routes/api.php`:
  - Legacy endpoints remain at `/api/examples` (non-JSON:API format)
  - JSON:API endpoints at `/api/v1/users` using `JsonApiRoute` facade
  - Both protected by `CheckToken` middleware and rate limiting

### JSON:API Endpoints
- `GET /api/v1/users` - List users (paginated, sortable, filterable)
- `POST /api/v1/users` - Create user
- `GET /api/v1/users/{id}` - Get single user
- `PATCH /api/v1/users/{id}` - Update user
- `DELETE /api/v1/users/{id}` - Delete user (returns 204)

### Request/Response Format
All requests require:
- `Authorization: Bearer {access_token}`
- `Accept: application/vnd.api+json`
- `Content-Type: application/vnd.api+json` (for POST/PATCH)

Example request body:
```json
{
  "data": {
    "type": "users",
    "attributes": {
      "name": "John Doe",
      "email": "john@example.com",
      "password": "SecurePassword123!"
    }
  }
}
```

### Postman Collection Updates
- Renamed collection to "Laravel JSON:API - Client Credentials"
- Added "JSON:API - Users" folder with all CRUD operations
- Updated headers to use `application/vnd.api+json`
- Added JSON:API compliance tests to requests
- Added example responses (success, validation errors, 404)
- Moved legacy endpoints to "Legacy - Examples" folder
- Added `last_user_id` collection variable for workflow automation

### Artisan Commands
```bash
php artisan jsonapi:server {name}              # Create new JSON:API server
php artisan jsonapi:schema {resource} --server=v1  # Create resource schema
php artisan jsonapi:request {resource} --server=v1 # Create request validation class
php artisan jsonapi:controller {name}          # Create JSON:API controller
```

### Documentation
- Updated `CLAUDE.md` with JSON:API architecture and usage instructions
- JSON:API package documentation: https://laraveljsonapi.io/
- JSON:API specification: https://jsonapi.org/

## Scribe API Documentation (Current Branch: scribe)
- Installed `knuckleswtf/scribe` v5.6.0 for interactive API documentation
- Published configuration to `config/scribe.php`

### Configuration
- **Type**: `laravel` - docs served as Blade views through Laravel routing
- **Authentication**: Enabled with Bearer token (OAuth 2.0 Client Credentials)
- **Example languages**: bash, javascript, php, python
- **Try It Out**: Enabled for interactive endpoint testing in browser
- **OpenAPI spec**: Enabled (v3.0.3)
- **Postman collection**: Enabled
- **Response calls**: Disabled (all endpoints require OAuth authentication)

### JSON:API Integration
- Updated intro text to explain JSON:API vs Legacy API versions
- JSON:API endpoints (`/api/v1/*`) documented via custom YAML file (`.scribe/endpoints/custom.1.yaml`)
  - Proper `Accept: application/vnd.api+json` and `Content-Type: application/vnd.api+json` headers
  - JSON:API formatted request/response examples
  - Query parameters for pagination, sorting, and filtering
- Legacy endpoints (`/api/examples`) auto-documented from controller docblocks
- Added `@group` docblock annotations to `ExampleController` for proper grouping

### Endpoint Groups
1. **JSON:API - Users** (5 endpoints)
   - `GET /api/v1/users` - List all users (paginated, sortable, filterable)
   - `POST /api/v1/users` - Create a user
   - `GET /api/v1/users/{user}` - Get a user
   - `PATCH /api/v1/users/{user}` - Update a user
   - `DELETE /api/v1/users/{user}` - Delete a user

2. **Legacy - Examples** (2 endpoints)
   - `GET /api/examples` - List examples
   - `GET /api/examples/{id}` - Get example by ID

### Generated Files
- `resources/views/scribe/` - Blade templates for docs UI
- `.scribe/` - Markdown and YAML source files for customization
  - `intro.md` - Introduction section
  - `auth.md` - Authentication documentation
  - `endpoints/custom.1.yaml` - JSON:API endpoint definitions
- `storage/app/private/scribe/collection.json` - Postman collection
- `storage/app/private/scribe/openapi.yaml` - OpenAPI specification

### Documentation Routes
- `/docs` - Interactive HTML documentation
- `/docs.postman` - Downloadable Postman collection
- `/docs.openapi` - OpenAPI spec

### Commands
- `php artisan scribe:generate` - Regenerate documentation
