# Laravel Passport Client Credentials Setup

This document describes the Laravel Passport client credentials authentication setup for this API.

## What Was Configured

### 1. Passport Installation
- Installed Laravel Passport v13.4.1 via Composer
- Published and ran Passport migrations
- Generated OAuth encryption keys (stored in `storage/oauth-*.key`)

### 2. Authentication Configuration
- Added `api` guard using Passport driver in [config/auth.php](config/auth.php)
- Configured Passport token expiration (1 hour) in [app/Providers/AppServiceProvider.php](app/Providers/AppServiceProvider.php)
- Passport OAuth routes registered automatically at `/oauth/*`

### 3. API Routes
- Created [routes/api.php](routes/api.php) with protected endpoints
- All routes under `/api` prefix
- Protected routes use `CheckToken` middleware (supports client credentials)
- Rate limiting: 60 requests per minute

### 4. Example Endpoints
- `GET /api/examples` - List example
- `GET /api/examples/{id}` - Show specific example
- Created [app/Http/Controllers/Api/ExampleController.php](app/Http/Controllers/Api/ExampleController.php)

### 5. Test Client Seeder
- Created [database/seeders/PassportClientSeeder.php](database/seeders/PassportClientSeeder.php)
- Generates OAuth client credentials for development/testing
- Outputs client ID and secret when run

## Usage

### Creating OAuth Clients

#### For Production
```bash
php artisan passport:client --client
```

#### For Development (via seeder)
```bash
php artisan db:seed --class=PassportClientSeeder
```

The seeder will output the client ID and secret. **Save these immediately** - the secret cannot be retrieved later!

### Getting an Access Token

Make a POST request to `/oauth/token`:

```bash
curl -X POST http://your-domain.com/oauth/token \
  -H "Content-Type: application/json" \
  -d '{
    "grant_type": "client_credentials",
    "client_id": "YOUR_CLIENT_ID",
    "client_secret": "YOUR_CLIENT_SECRET",
    "scope": "*"
  }'
```

Response:
```json
{
  "token_type": "Bearer",
  "expires_in": 3600,
  "access_token": "eyJ0eXAiOiJKV1QiLCJhbGc..."
}
```

### Accessing Protected Endpoints

Include the access token in the Authorization header:

```bash
curl -X GET http://your-domain.com/api/examples \
  -H "Authorization: Bearer YOUR_ACCESS_TOKEN" \
  -H "Accept: application/json"
```

## Key Files Modified

- [config/auth.php](config/auth.php) - Added API guard
- [bootstrap/app.php](bootstrap/app.php) - Registered API routes
- [app/Providers/AppServiceProvider.php](app/Providers/AppServiceProvider.php) - Passport configuration
- [routes/api.php](routes/api.php) - API routes with authentication
- [database/seeders/DatabaseSeeder.php](database/seeders/DatabaseSeeder.php) - Added PassportClientSeeder

## Important Notes

### Client Credentials vs User Authentication
- Client credentials = machine-to-machine (no user involved)
- The token's subject (`sub`) is the client ID, not a user ID
- Use `CheckToken` middleware, not `auth:api` middleware
- No user model required for client credentials

### Token Expiration
- Access tokens expire after 1 hour (configurable in AppServiceProvider)
- Request a new token when expired

### Middleware
- `CheckToken` - Validates OAuth token (works with client credentials)
- `throttle:60,1` - Rate limiting (60 requests per minute)

### Security
- Never commit client secrets to version control
- Store secrets securely (environment variables, secret management systems)
- Use HTTPS in production
- Rotate credentials regularly

## Testing

The setup has been tested and verified:
1. Successfully obtains access token with client credentials
2. Protected endpoints accept valid tokens
3. Protected endpoints reject unauthenticated requests
4. Token expiration works as configured

## Next Steps

When building your API:
1. Remove or modify example endpoints in [routes/api.php](routes/api.php)
2. Create your own controllers in `app/Http/Controllers/Api/`
3. Add routes to the authenticated group in [routes/api.php](routes/api.php)
4. Consider implementing scope-based permissions if needed
5. Set up proper logging and monitoring
6. Create production OAuth clients (not via seeder)
