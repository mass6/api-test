<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PassportClientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create a test client credentials client for development
        $clientId = (string) Str::uuid();
        $clientSecret = base64_encode(hash('sha256', random_bytes(40), true));

        DB::table('oauth_clients')->insert([
            'id' => $clientId,
            'owner_type' => null, // null for client credentials
            'owner_id' => null,
            'name' => 'Test Integration Client',
            'secret' => password_hash($clientSecret, PASSWORD_BCRYPT),
            'provider' => null,
            'redirect_uris' => json_encode([]),
            'grant_types' => json_encode(['client_credentials']),
            'revoked' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Output the credentials for testing
        $this->command->info('Client credentials created:');
        $this->command->info("Client ID: {$clientId}");
        $this->command->info("Client Secret: {$clientSecret}");
        $this->command->warn('Save these credentials - the secret cannot be retrieved later!');

        // Generate a new client credentials token for the client
        $this->command->info('');
        $this->command->info('Generating access token...');

        try {
            // Use Laravel's HTTP client to make internal request to token endpoint
            // This is simpler and more reliable than manually creating JWTs
            $response = \Illuminate\Support\Facades\Http::asForm()->post(url('/oauth/token'), [
                'grant_type' => 'client_credentials',
                'client_id' => $clientId,
                'client_secret' => $clientSecret,
            ]);

            if ($response->successful()) {
                $token = $response->json('access_token');
                $expiresIn = $response->json('expires_in');

                $this->command->info('Access Token Generated Successfully!');
                $this->command->info("Token: {$token}");
                $this->command->info("Expires in: " . ($expiresIn / 86400) . " days");
                $this->command->warn('Copy this token to use in your API requests!');
            } else {
                $this->command->error('Failed to generate access token.');
                $this->command->error($response->body());
            }
        } catch (\Exception $e) {
            $this->command->error('Error generating token: ' . $e->getMessage());
            $this->command->warn('You can manually generate a token by making a POST request to /oauth/token');
        }

        // You can add more test clients here as needed
    }
}
