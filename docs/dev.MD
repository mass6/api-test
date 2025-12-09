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

