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

        // You can add more test clients here as needed
    }
}
