<?php

use Knuckles\Scribe\Extracting\Strategies;
use Knuckles\Scribe\Config\Defaults;
use Knuckles\Scribe\Config\AuthIn;
use function Knuckles\Scribe\Config\{removeStrategies, configureStrategy};

// Only the most common configs are shown. See the https://scribe.knuckles.wtf/laravel/reference/config for all.

return [
    // The HTML <title> for the generated documentation.
    'title' => config('app.name') . ' API Documentation',

    // A short description of your API. Will be included in the docs webpage, Postman collection and OpenAPI spec.
    'description' => '',

    // Text to place in the "Introduction" section, right after the `description`. Markdown and HTML are supported.
    'intro_text' => <<<'INTRO'
This documentation provides all the information you need to work with our API.

## API Versions

### JSON:API v1 (Recommended)
The primary API follows the [JSON:API specification](https://jsonapi.org/). All endpoints under `/api/v1` require:
- `Accept: application/vnd.api+json`
- `Content-Type: application/vnd.api+json` (for POST/PATCH requests)

### Legacy API
Legacy endpoints under `/api/examples` use standard JSON format with `application/json` content type.

<aside>As you scroll, you'll see code examples for working with the API in different programming languages in the dark area to the right (or as part of the content on mobile).
You can switch the language used with the tabs at the top right (or from the nav menu at the top left on mobile).</aside>
INTRO,

    // The base URL displayed in the docs.
    // If you're using `laravel` type, you can set this to a dynamic string, like '{{ config("app.tenant_url") }}' to get a dynamic base URL.
    'base_url' => config("app.url"),

    // Routes to include in the docs
    'routes' => [
        // Legacy API endpoints (auto-documented from controller docblocks)
        [
            'match' => [
                'prefixes' => ['api/*'],
                'domains' => ['*'],
            ],
            'include' => [],
            'exclude' => [
                'v1.users.*'
            ],
            'apply' => [
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                ],
                // Disable response calls - endpoints require OAuth authentication
                'response_calls' => [
                    'methods' => [],
                ],
            ],
        ],
        // Note: JSON:API v1 endpoints are documented via custom.1.yaml
        // They are excluded from auto-generation because they use a vendor controller
    ],

    // The type of documentation output to generate.
    // - "static" will generate a static HTMl page in the /public/docs folder,
    // - "laravel" will generate the documentation as a Blade view, so you can add routing and authentication.
    // - "external_static" and "external_laravel" do the same as above, but pass the OpenAPI spec as a URL to an external UI template
    'type' => 'external_laravel',

    // See https://scribe.knuckles.wtf/laravel/reference/config#theme for supported options
    'theme' => 'scalar',

    'static' => [
        // HTML documentation, assets and Postman collection will be generated to this folder.
        // Source Markdown will still be in resources/docs.
        'output_path' => 'public/docs',
    ],

    'laravel' => [
        // Whether to automatically create a docs route for you to view your generated docs. You can still set up routing manually.
        'add_routes' => true,

        // URL path to use for the docs endpoint (if `add_routes` is true).
        // By default, `/docs` opens the HTML page, `/docs.postman` opens the Postman collection, and `/docs.openapi` the OpenAPI spec.
        'docs_url' => '/docs',

        // Directory within `public` in which to store CSS and JS assets.
        // By default, assets are stored in `public/vendor/scribe`.
        // If set, assets will be stored in `public/{{assets_directory}}`
        'assets_directory' => null,

        // Middleware to attach to the docs endpoint (if `add_routes` is true).
        'middleware' => [],
    ],

    'external' => [
        'html_attributes' => []
    ],

    'try_it_out' => [
        // Add a Try It Out button to your endpoints so consumers can test endpoints right from their browser.
        // Don't forget to enable CORS headers for your endpoints.
        'enabled' => true,

        // The base URL to use in the API tester. Leave as null to be the same as the displayed URL (`scribe.base_url`).
        'base_url' => null,

        // [Laravel Sanctum] Fetch a CSRF token before each request, and add it as an X-XSRF-TOKEN header.
        'use_csrf' => false,

        // The URL to fetch the CSRF token from (if `use_csrf` is true).
        'csrf_url' => '/sanctum/csrf-cookie',
    ],

    // How is your API authenticated? This information will be used in the displayed docs, generated examples and response calls.
    'auth' => [
        // Set this to true if ANY endpoints in your API use authentication.
        'enabled' => true,

        // Set this to true if your API should be authenticated by default. If so, you must also set `enabled` (above) to true.
        // You can then use @unauthenticated or @authenticated on individual endpoints to change their status from the default.
        'default' => true,

        // Where is the auth value meant to be sent in a request?
        'in' => AuthIn::BEARER->value,

        // The name of the auth parameter (e.g. token, key, apiKey) or header (e.g. Authorization, Api-Key).
        'name' => 'Authorization',

        // The value of the parameter to be used by Scribe to authenticate response calls.
        // This will NOT be included in the generated documentation. If empty, Scribe will use a random value.
        'use_value' => env('SCRIBE_AUTH_KEY'),

        // Placeholder your users will see for the auth parameter in the example requests.
        // Set this to null if you want Scribe to use a random value as placeholder instead.
        'placeholder' => '{ACCESS_TOKEN}',

        // Any extra authentication-related info for your users. Markdown and HTML are supported.
        'extra_info' => <<<'AUTH'
This API uses **OAuth 2.0 Client Credentials** for authentication.

To obtain an access token, make a POST request to `/oauth/token`:

```bash
curl -X POST http://your-app.com/oauth/token \
  -H "Content-Type: application/x-www-form-urlencoded" \
  -d "grant_type=client_credentials" \
  -d "client_id=YOUR_CLIENT_ID" \
  -d "client_secret=YOUR_CLIENT_SECRET"
```

Include the returned `access_token` in the Authorization header of all API requests.
AUTH,
    ],

    // Example requests for each endpoint will be shown in each of these languages.
    // Supported options are: bash, javascript, php, python
    // To add a language of your own, see https://scribe.knuckles.wtf/laravel/advanced/example-requests
    // Note: does not work for `external` docs types
    'example_languages' => [
        'bash',
        'javascript',
        'php',
        'python',
    ],

    // Generate a Postman collection (v2.1.0) in addition to HTML docs.
    // For 'static' docs, the collection will be generated to public/docs/collection.json.
    // For 'laravel' docs, it will be generated to storage/app/scribe/collection.json.
    // Setting `laravel.add_routes` to true (above) will also add a route for the collection.
    'postman' => [
        'enabled' => true,

        'overrides' => [
            // 'info.version' => '2.0.0',
        ],
    ],

    // Generate an OpenAPI spec in addition to docs webpage.
    // For 'static' docs, the collection will be generated to public/docs/openapi.yaml.
    // For 'laravel' docs, it will be generated to storage/app/scribe/openapi.yaml.
    // Setting `laravel.add_routes` to true (above) will also add a route for the spec.
    'openapi' => [
        'enabled' => true,

        // The OpenAPI spec version to generate. Supported versions: '3.0.3', '3.1.0'.
        // OpenAPI 3.1 is more compatible with JSON Schema and is becoming the dominant version.
        // See https://spec.openapis.org/oas/v3.1.0 for details on 3.1 changes.
        'version' => '3.0.3',

        'overrides' => [
            // 'info.version' => '2.0.0',
            'tags' => [
                [
                    'name' => 'Introduction',
                    'description' => <<<'TAG'
This API follows the [JSON:API specification](https://jsonapi.org/) (v1.0). All requests and responses use the `application/vnd.api+json` content type.

**Downloads:** [Postman Collection](/docs.postman) | [OpenAPI Spec](/docs.openapi)

### Request Headers

All JSON:API requests should include these headers:

```
Content-Type: application/vnd.api+json
Accept: application/vnd.api+json
Authorization: Bearer {ACCESS_TOKEN}
```
TAG,
                ],
                [
                    'name' => 'Authentication',
                    'description' => <<<'TAG'
This API uses **OAuth2 Client Credentials** authentication via Laravel Passport.

### Obtaining Credentials

To access the API, you need a **client ID** and **client secret**. Contact the DriversDepot Integration Services team to request credentials.

### Token Lifecycle

Access tokens are valid for **1 year** (31,536,000 seconds). Store your token securely and reuse it for subsequent requests until it expires.

### Making Authenticated Requests

Include your access token in the `Authorization` header of every request:

```
Authorization: Bearer {access_token}
```

See the [OAuth endpoint](#tag/OAuth) for details on obtaining an access token.

---

> 💡 **Postman Tip: Auto-save Access Tokens**
>
> When using the downloaded Postman collection, you can configure the OAuth token request to automatically save the access token to a collection variable:
>
> 1. Open the **POST /oauth/token** request in Postman
> 2. Go to the **Scripts** tab → **Post-response**
> 3. Add this script:
>    ```javascript
>    var jsonData = pm.response.json();
>    pm.collectionVariables.set("ACCESS_TOKEN", jsonData.access_token);
>    ```
> 4. Create a collection variable named `ACCESS_TOKEN`
> 5. Update other requests to use `{{ACCESS_TOKEN}}` in the Authorization header
>
> Now each time you request a new token, it will automatically update across all requests in the collection.
TAG,
                ],
                [
                    'name' => 'Pagination',
                    'description' => <<<'TAG'
All collection endpoints return paginated results. Pagination information is included in the `meta.page` object of every response.

### Parameters

| Parameter | Description | Default |
|-----------|-------------|---------|
| `page[number]` | The page number to retrieve | 1 |
| `page[size]` | Number of items per page | 15 |

### Example Request

```
GET /api/v1/fleetcard-transactions?page[number]=2&page[size]=25
```

### Response

The `meta.page` object contains:

| Field | Description |
|-------|-------------|
| `currentPage` | The current page number |
| `from` | The starting record number on this page |
| `lastPage` | The total number of pages |
| `perPage` | Number of items per page |
| `to` | The ending record number on this page |
| `total` | Total number of records |
TAG,
                ],
                [
                    'name' => 'Filtering',
                    'description' => <<<'TAG'
Collection endpoints support filtering via the `filter` query parameter. Filters use the format `filter[field]=value` or `filter[field][operator]=value` for comparison operators.

### Filter Operators

| Operator | Description | Example |
|----------|-------------|---------|
| `eq` | Equals (default) | `filter[status]=completed` |
| `neq` | Not equals | `filter[status][neq]=pending` |
| `gt` | Greater than | `filter[txnNo][gt]=1000` |
| `gte` | Greater than or equal | `filter[txnDate][gte]=2024-01-01` |
| `lt` | Less than | `filter[txnNo][lt]=5000` |
| `lte` | Less than or equal | `filter[txnDate][lte]=2024-12-31` |
| `in` | In list (comma-separated) | `filter[prodCode][in]=ULP,DSL,PREM` |
| `nin` | Not in list (comma-separated) | `filter[prodCode][nin]=LPG,CNG` |
| `null` | Is null | `filter[prodCode][null]=1` |
| `notnull` | Is not null | `filter[prodCode][notnull]=1` |
| `like` | Contains (wildcard search) | `filter[prodDesc][like]=diesel` |

### Example Requests

**Simple equality filter:**
```
GET /api/v1/fleetcard-transactions?filter[costCentre]=SALES
```

**Not equals filter:**
```
GET /api/v1/fleetcard-transactions?filter[status][neq]=cancelled
```

**Date range filter:**
```
GET /api/v1/fleetcard-transactions?filter[txnDate][gte]=2024-01-01&filter[txnDate][lte]=2024-01-31
```

**In list filter (comma-separated values):**
```
GET /api/v1/fleetcard-transactions?filter[prodCode][in]=ULP,DSL,PREM
```

**Not in list filter:**
```
GET /api/v1/fleetcard-transactions?filter[txnDate][nin]=2024-12-25,2024-12-26
```

**Null filter:**
```
GET /api/v1/fleetcard-transactions?filter[prodCode][null]=1
```

**Not null filter:**
```
GET /api/v1/fleetcard-transactions?filter[prodCode][notnull]=1
```

**Like filter (contains search):**
```
GET /api/v1/fleetcard-transactions?filter[prodDesc][like]=diesel
```

**Like filter with custom wildcards:**
```
GET /api/v1/fleetcard-transactions?filter[prodDesc][like]=diesel%
```

### Filter Reflection in Response

When filters are applied, they are reflected in the `meta.filter` object of the response. All filter operators are normalized for consistency—simple equality filters are shown as `{"eq": "value"}`.

```json
{
  "meta": {
    "page": { "..." },
    "filter": {
      "costCentre": {"eq": "SALES"},
      "txnDate": {"gte": "2024-01-01", "lte": "2024-01-31"}
    }
  }
}
```
TAG,
                ],
                [
                    'name' => 'Sorting',
                    'description' => <<<'TAG'
Collection endpoints support sorting via the `sort` query parameter. Prefix the field name with `-` for descending order.

### Example Requests

**Ascending sort:**
```
GET /api/v1/fleetcard-transactions?sort=txnDate
```

**Descending sort:**
```
GET /api/v1/fleetcard-transactions?sort=-txnDate
```

**Multiple sort fields:**
```
GET /api/v1/fleetcard-transactions?sort=-txnDate,companyCode
```
TAG,
                ],
                [
                    'name' => 'Compound Documents',
                    'description' => <<<'TAG'
The JSON:API specification allows related resources to be included in the same response using the `include` query parameter. This reduces the number of HTTP requests needed to fetch related data.

### The Include Parameter

Use the `include` parameter to specify which relationships should be included in the response:

```
GET /api/v1/fleetcard-file-lines/1?include=transaction
```

### Response Structure

When related resources are included, the response contains:

1. **`data`**: The primary resource with a `relationships` object containing resource linkage
2. **`included`**: An array of related resource objects

```json
{
  "jsonapi": {
    "version": "1.0"
  },
  "data": {
    "type": "fleetcard-file-lines",
    "id": "1",
    "attributes": {
      "lineNumber": 2,
      "lineContent": "..."
    },
    "relationships": {
      "transaction": {
        "links": {
          "related": "http://example.com/api/v1/fleetcard-file-lines/1/transaction",
          "self": "http://example.com/api/v1/fleetcard-file-lines/1/relationships/transaction"
        },
        "data": {
          "type": "fleetcard-transactions",
          "id": "42"
        }
      }
    }
  },
  "included": [
    {
      "type": "fleetcard-transactions",
      "id": "42",
      "attributes": {
        "txnNo": "379484641",
        "txnDate": "2025-05-14T21:53:00.000000Z",
        "invoiceAmount": 1031.75
      }
    }
  ]
}
```

### Including Multiple Relationships

To include multiple relationships, separate them with commas:

```
GET /api/v1/fleetcard-transactions/42?include=file,fileLine
```

### Nested Relationships

You can include nested relationships using dot notation:

```
GET /api/v1/fleetcard-files/1?include=lines.transaction
```

This includes both the file's lines and each line's associated transaction.

### Empty Relationships

If a relationship is empty (no related resource exists), the `relationships` object will show `"data": null` for to-one relationships or `"data": []` for to-many relationships. The `included` array will not contain entries for empty relationships.

```json
{
  "data": {
    "type": "fleetcard-file-lines",
    "id": "1",
    "relationships": {
      "transaction": {
        "data": null
      }
    }
  }
}
```
TAG,
                ],
                [
                    'name' => 'Sparse Fieldsets',
                    'description' => <<<'TAG'
The JSON:API specification allows clients to request only specific fields for each resource type using the `fields` query parameter. This reduces payload size and improves performance by excluding unnecessary data.

### The Fields Parameter

Use `fields[type]` to specify which fields should be included for a given resource type:

```
GET /api/v1/fleetcard-transactions?fields[fleetcard-transactions]=txnNo,txnDate,invoiceAmount
```

### Response Structure

When sparse fieldsets are applied, only the requested attributes are returned:

```json
{
  "jsonapi": {"version": "1.0"},
  "data": {
    "type": "fleetcard-transactions",
    "id": "1",
    "attributes": {
      "txnNo": "TXN001",
      "txnDate": "2024-01-15T10:30:00.000000Z",
      "invoiceAmount": "76.15"
    }
  }
}
```

### Multiple Resource Types

When using compound documents with `include`, you can specify fields for each resource type:

```
GET /api/v1/fleetcard-files/1?include=lines&fields[fleetcard-files]=filename,status&fields[fleetcard-file-lines]=lineNumber,processedAt
```

This returns only `filename` and `status` for the file, and only `lineNumber` and `processedAt` for included lines.

### Important Notes

- The `type` and `id` fields are always included regardless of the fields parameter
- Relationship links are still included unless you explicitly exclude them
- Field names use camelCase (e.g., `txnDate`, `invoiceAmount`, `costCentre`)
- Invalid field names are ignored
TAG,
                ],
                ['name' => 'OAuth'],
                ['name' => 'Status'],
                ['name' => 'Users'],
            ],
            'x-tagGroups' => [
                [
                    'name' => 'Getting Started',
                    'tags' => [
                        'Introduction',
                        'Authentication',
                        'Pagination',
                        'Filtering',
                        'Sorting',
                        'Compound Documents',
                        'Sparse Fieldsets',
                    ],
                ],
                [
                    'name' => 'Endpoints',
                    'tags' => [
                        'OAuth',
                        'Status',
                        'Users',
                    ],
                ],
            ],
        ],

        // Additional generators to use when generating the OpenAPI spec.
        // Should extend `Knuckles\Scribe\Writing\OpenApiSpecGenerators\OpenApiGenerator`.
        'generators' => [],
    ],

    'groups' => [
        // Endpoints which don't have a @group will be placed in this default group.
        'default' => 'Endpoints',

        // By default, Scribe will sort groups alphabetically, and endpoints in the order their routes are defined.
        // You can override this by listing the groups, subgroups and endpoints here in the order you want them.
        // See https://scribe.knuckles.wtf/blog/laravel-v4#easier-sorting and https://scribe.knuckles.wtf/laravel/reference/config#order for details
        // Note: does not work for `external` docs types
        'order' => [
            'Authentication',
            'Status',
            'Users',
        ],
    ],

    // Custom logo path. This will be used as the value of the src attribute for the <img> tag,
    // so make sure it points to an accessible URL or path. Set to false to not use a logo.
    // For example, if your logo is in public/img:
    // - 'logo' => '../img/logo.png' // for `static` type (output folder is public/docs)
    // - 'logo' => 'img/logo.png' // for `laravel` type
    'logo' => 'img/logo.png',

    // Customize the "Last updated" value displayed in the docs by specifying tokens and formats.
    // Examples:
    // - {date:F j Y} => March 28, 2022
    // - {git:short} => Short hash of the last Git commit
    // Available tokens are `{date:<format>}` and `{git:<format>}`.
    // The format you pass to `date` will be passed to PHP's `date()` function.
    // The format you pass to `git` can be either "short" or "long".
    // Note: does not work for `external` docs types
    'last_updated' => 'Last updated: {date:F j, Y}',

    'examples' => [
        // Set this to any number to generate the same example values for parameters on each run,
        'faker_seed' => 1234,

        // With API resources and transformers, Scribe tries to generate example models to use in your API responses.
        // By default, Scribe will try the model's factory, and if that fails, try fetching the first from the database.
        // You can reorder or remove strategies here.
        'models_source' => ['factoryCreate', 'factoryMake', 'databaseFirst'],
    ],

    // The strategies Scribe will use to extract information about your routes at each stage.
    // Use configureStrategy() to specify settings for a strategy in the list.
    // Use removeStrategies() to remove an included strategy.
    'strategies' => [
        'metadata' => [
            ...Defaults::METADATA_STRATEGIES,
        ],
        'headers' => [
            ...Defaults::HEADERS_STRATEGIES,
            // Headers are configured per route group in 'routes' config
        ],
        'urlParameters' => [
            ...Defaults::URL_PARAMETERS_STRATEGIES,
        ],
        'queryParameters' => [
            ...Defaults::QUERY_PARAMETERS_STRATEGIES,
        ],
        'bodyParameters' => [
            ...Defaults::BODY_PARAMETERS_STRATEGIES,
        ],
        'responses' => removeStrategies(
            Defaults::RESPONSES_STRATEGIES,
            // Disable response calls - all API endpoints require OAuth authentication
            [Strategies\Responses\ResponseCalls::class]
        ),
        'responseFields' => [
            ...Defaults::RESPONSE_FIELDS_STRATEGIES,
        ]
    ],

    // For response calls, API resource responses and transformer responses,
    // Scribe will try to start database transactions, so no changes are persisted to your database.
    // Tell Scribe which connections should be transacted here. If you only use one db connection, you can leave this as is.
    'database_connections_to_transact' => [config('database.default')],

    'fractal' => [
        // If you are using a custom serializer with league/fractal, you can specify it here.
        'serializer' => null,
    ],
];
