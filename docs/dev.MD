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

