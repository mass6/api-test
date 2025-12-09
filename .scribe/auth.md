# Authenticating requests

To authenticate requests, include an **`Authorization`** header with the value **`"Bearer {ACCESS_TOKEN}"`**.

All authenticated endpoints are marked with a `requires authentication` badge in the documentation below.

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
