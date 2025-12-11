# Laravel JSON:API Test Application

A proof-of-concept API application demonstrating the integration of Laravel JSON:API, OAuth2 authentication, and comprehensive API documentation.

## Overview

This application showcases how several powerful Laravel packages can work together to create a fully-featured, standards-compliant REST API:

- **[Laravel JSON:API](https://laraveljsonapi.io/)** - Full implementation of the JSON:API specification (v1.0)
- **[Laravel Passport](https://laravel.com/docs/passport)** - OAuth2 authentication using client credentials grant for machine-to-machine access
- **[Scribe](https://scribe.knuckles.wtf/)** - Comprehensive API documentation generation

The application includes custom enhancements for filtering, sorting metadata, and sparse fieldsets to demonstrate advanced JSON:API features.

## Features

### JSON:API Implementation
- **Resources**: Users and Companies with bidirectional relationships
- **Filtering**: Advanced filtering with multiple operators (eq, neq, gt, gte, lt, lte, in, nin, null, notnull, like)
- **Sorting**: Multi-field sorting with ascending/descending support
- **Pagination**: Configurable page size with full pagination metadata
- **Compound Documents**: Include related resources in a single request
- **Sparse Fieldsets**: Request only the fields you need to reduce payload size

### Custom Enhancements
- **`WhereField` Filter** - Custom filter implementation supporting advanced query operators beyond standard JSON:API
- **`JsonApiFilterMeta` Middleware** - Automatically adds applied filters and sorting to response metadata for debugging and transparency
- **Filter Metadata Reflection** - See exactly what filters were applied in the `meta.filter` object
- **Sort Metadata Reflection** - View applied sorting parameters in structured format in `meta.sort`

### Authentication
- OAuth2 Client Credentials grant for secure machine-to-machine API access
- Tokens valid for 1 year
- Automatic token generation during database seeding for development

### Documentation
- Comprehensive API documentation generated with Scribe
- Interactive "Try It Out" feature
- Postman collection export
- OpenAPI specification export
- Detailed examples for all JSON:API features

## Quick Start

### Installation

```bash
# Clone the repository
git clone <repository-url>
cd api-test

# Install dependencies and setup
composer setup
```

The `composer setup` command runs:
- Composer install
- Environment file creation
- Application key generation
- Database migrations
- NPM install
- Asset building

### Database Setup

```bash
# Run migrations
php artisan migrate

# Seed the database with sample data
php artisan db:seed

# The seeder will output:
# - OAuth client credentials
# - A ready-to-use access token
```

### Development Server

```bash
# Start development environment (server, queue, logs, Vite)
composer dev

# Or run services individually:
php artisan serve          # API server
npm run dev               # Frontend assets with hot reload
php artisan queue:listen  # Background jobs
php artisan pail          # Log viewer
```

### Access the API

- **API Base URL**: `http://localhost:8000/api/v1`
- **API Documentation**: `http://localhost:8000/docs`

## API Examples

### Authentication

First, obtain an access token:

```bash
curl -X POST http://localhost:8000/oauth/token \
  -H "Content-Type: application/x-www-form-urlencoded" \
  -d "grant_type=client_credentials" \
  -d "client_id=YOUR_CLIENT_ID" \
  -d "client_secret=YOUR_CLIENT_SECRET"
```

### Basic Requests

```bash
# List all users
curl http://localhost:8000/api/v1/users \
  -H "Authorization: Bearer {token}" \
  -H "Accept: application/vnd.api+json"

# Get a specific user with company included
curl "http://localhost:8000/api/v1/users/1?include=company" \
  -H "Authorization: Bearer {token}" \
  -H "Accept: application/vnd.api+json"

# Filter users by department
curl "http://localhost:8000/api/v1/users?filter[department]=Engineering" \
  -H "Authorization: Bearer {token}" \
  -H "Accept: application/vnd.api+json"
```

### Advanced Filtering

```bash
# Multiple operators
curl "http://localhost:8000/api/v1/users?filter[score][gte]=80&filter[department]=Engineering" \
  -H "Authorization: Bearer {token}" \
  -H "Accept: application/vnd.api+json"

# Date range filtering
curl "http://localhost:8000/api/v1/users?filter[hireDate][gte]=2024-01-01&filter[hireDate][lte]=2024-12-31" \
  -H "Authorization: Bearer {token}" \
  -H "Accept: application/vnd.api+json"

# Pattern matching
curl "http://localhost:8000/api/v1/companies?filter[name][like]=Corp" \
  -H "Authorization: Bearer {token}" \
  -H "Accept: application/vnd.api+json"
```

### Sorting

```bash
# Sort by multiple fields
curl "http://localhost:8000/api/v1/users?sort=-score,name" \
  -H "Authorization: Bearer {token}" \
  -H "Accept: application/vnd.api+json"
```

### Sparse Fieldsets

```bash
# Request only specific fields
curl "http://localhost:8000/api/v1/users?fields[users]=name,email,department" \
  -H "Authorization: Bearer {token}" \
  -H "Accept: application/vnd.api+json"

# With relationships (must include relationship in fields)
curl "http://localhost:8000/api/v1/users?include=company&fields[users]=name,email,company&fields[companies]=name" \
  -H "Authorization: Bearer {token}" \
  -H "Accept: application/vnd.api+json"
```

## Project Structure

```
app/
├── Http/
│   └── Middleware/
│       └── JsonApiFilterMeta.php    # Custom middleware for filter/sort metadata
├── JsonApi/
│   ├── Filters/
│   │   └── WhereField.php           # Advanced filtering implementation
│   └── V1/
│       ├── Server.php                # JSON:API server configuration
│       ├── BaseSchema.php            # Base schema for authorization
│       ├── Users/
│       │   ├── UserSchema.php        # User resource schema
│       │   └── UserRequest.php       # User validation rules
│       └── Companies/
│           ├── CompanySchema.php     # Company resource schema
│           └── CompanyRequest.php    # Company validation rules
├── Models/
│   ├── User.php                      # User Eloquent model
│   └── Company.php                   # Company Eloquent model
database/
├── migrations/                        # Database schema migrations
├── factories/                         # Model factories for testing/seeding
└── seeders/
    ├── DatabaseSeeder.php            # Main seeder
    └── PassportClientSeeder.php      # OAuth client seeder with token generation
.scribe/
├── endpoints/
│   ├── custom.1.yaml                 # User endpoints documentation
│   └── custom.2.yaml                 # Company endpoints documentation
├── intro.md                          # API introduction
└── auth.md                           # Authentication guide
config/
├── jsonapi.php                       # JSON:API configuration
├── passport.php                      # OAuth configuration
└── scribe.php                        # Documentation configuration
```

## Key Concepts

### JSON:API Resources

**Users** (`/api/v1/users`)
- Attributes: name, email, hireDate, department, onboarded, score
- Relationships: belongsTo Company
- Filters: name, email, hireDate, department, onboarded, score

**Companies** (`/api/v1/companies`)
- Attributes: name, address
- Relationships: hasMany Users
- Filters: name, address

### Filter Operators

| Operator | Description | Example |
|----------|-------------|---------|
| `eq` | Equals (default) | `filter[department]=Engineering` |
| `neq` | Not equals | `filter[department][neq]=Sales` |
| `gt` | Greater than | `filter[score][gt]=80` |
| `gte` | Greater than or equal | `filter[score][gte]=75` |
| `lt` | Less than | `filter[hireDate][lt]=2024-12-31` |
| `lte` | Less than or equal | `filter[hireDate][lte]=2024-12-31` |
| `in` | In list | `filter[department][in]=Engineering,Sales` |
| `nin` | Not in list | `filter[department][nin]=HR,Finance` |
| `null` | Is null | `filter[department][null]=1` |
| `notnull` | Is not null | `filter[department][notnull]=1` |
| `like` | Pattern match | `filter[name][like]=john` |

### Response Metadata

The custom `JsonApiFilterMeta` middleware enriches responses with applied query parameters:

```json
{
  "data": [...],
  "meta": {
    "page": {
      "currentPage": 1,
      "total": 100,
      "perPage": 15
    },
    "filter": {
      "department": {"eq": "Engineering"},
      "score": {"gte": "80"}
    },
    "sort": [
      {"field": "score", "direction": "desc"},
      {"field": "name", "direction": "asc"}
    ]
  }
}
```

## Development

### Testing

```bash
# Run all tests
composer test

# Run specific test suite
php artisan test --testsuite=Feature
php artisan test --testsuite=Unit

# Run specific test file
php artisan test tests/Feature/ExampleTest.php
```

### Code Quality

```bash
# Format code with Laravel Pint
./vendor/bin/pint
```

### Documentation

```bash
# Regenerate API documentation
php artisan scribe:generate
```

Documentation is available at `/docs` and includes:
- Getting Started guide with JSON:API concepts
- Authentication instructions
- All endpoints with examples
- Postman collection
- OpenAPI specification

## Technical Stack

- **PHP**: 8.2+
- **Laravel**: 12.x
- **Database**: MySQL (configurable)
- **Frontend**: Vite + Tailwind CSS v4
- **Authentication**: Laravel Passport (OAuth2)
- **API Spec**: JSON:API v1.0
- **Documentation**: Scribe with Scalar theme

## Learning Resources

- [JSON:API Specification](https://jsonapi.org/)
- [Laravel JSON:API Documentation](https://laraveljsonapi.io/)
- [Laravel Passport Documentation](https://laravel.com/docs/passport)
- [Scribe Documentation](https://scribe.knuckles.wtf/)

## License

This is a proof-of-concept application. The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
