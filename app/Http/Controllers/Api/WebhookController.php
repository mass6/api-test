<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

/**
 * @group Webhooks
 *
 * Endpoints for receiving inbound webhook events from third-party systems.
 */
class WebhookController extends Controller
{
    private const CSV_STORAGE_DIR = 'webhooks/inbound';

    /**
     * Receive webhook event
     *
     * Accepts an inbound webhook POST payload. Currently open (no auth) — HMAC
     * signature validation will be added later.
     *
     * @unauthenticated
     *
     * @response 200 {"received": true, "timestamp": "2026-05-16T10:30:00+00:00"}
     */
    public function store(Request $request, string $customerName): JsonResponse
    {
        $logChannel = config('logging.default');

        // Sanitize: strip any path components so the customer name can never
        // escape the storage directory (path traversal).
        $customer = basename(trim($customerName));
        if ($customer === '' || $customer === '.' || $customer === '..') {
            $customer = 'unknown';
        }

        if ($this->looksLikeCsv($request)) {
            $this->handleCsv($request, $logChannel, $customer);
        } else {
            Log::channel($logChannel)->info('Webhook received', [
                'customer' => $customer,
                'headers' => $request->headers->all(),
                'payload' => $request->json()->all(),
                'raw_body' => $request->getContent(),
            ]);
        }

        return response()->json([
            'received' => true,
            'timestamp' => now()->toIso8601String(),
        ]);
    }

    private function looksLikeCsv(Request $request): bool
    {
        $contentType = strtolower((string) $request->header('Content-Type', ''));
        $payloadFormat = strtolower((string) $request->header('x-syncor-payload-format', ''));

        return str_contains($contentType, 'text/csv') || $payloadFormat === 'csv';
    }

    private function handleCsv(Request $request, string $logChannel, string $customer): void
    {
        $body = $request->getContent();
        $deliveryId = $request->header('x-syncor-delivery-id');
        $eventId = $request->header('x-syncor-event-id');
        $eventType = $request->header('x-syncor-event-type');
        $contentDisposition = $request->header('Content-Disposition');

        if (strlen($body) === 0) {
            Log::channel($logChannel)->warning('Webhook received empty CSV body', [
                'delivery_id' => $deliveryId,
                'event_id' => $eventId,
                'event_type' => $eventType,
            ]);

            return;
        }

        $name = $this->parseFilename($contentDisposition)
            ?? $this->fallbackFilename($deliveryId);

        $path = $this->resolveAvailablePath($customer, $name, $logChannel, $deliveryId);

        $ok = Storage::disk('local')->put($path, $body);

        if ($ok === false) {
            Log::channel($logChannel)->error('Webhook CSV write failed', [
                'delivery_id' => $deliveryId,
                'attempted_path' => $path,
                'bytes' => strlen($body),
            ]);

            return;
        }

        Log::channel($logChannel)->info('Webhook received', [
            'customer' => $customer,
            'headers' => $request->headers->all(),
            'saved_path' => $path,
            'saved_bytes' => strlen($body),
            'original_filename' => $contentDisposition,
            'delivery_id' => $deliveryId,
            'event_id' => $eventId,
            'event_type' => $eventType,
        ]);
    }

    private function parseFilename(?string $contentDisposition): ?string
    {
        if ($contentDisposition === null || $contentDisposition === '') {
            return null;
        }

        if (! preg_match('/filename\*?=(?:"([^"]+)"|([^;\s]+))/i', $contentDisposition, $m)) {
            return null;
        }

        $raw = $m[1] !== '' ? $m[1] : ($m[2] ?? '');
        $clean = basename($raw);

        if ($clean === '' || $clean === '.' || $clean === '..') {
            return null;
        }

        return $clean;
    }

    private function fallbackFilename(?string $deliveryId): string
    {
        $stub = $deliveryId !== null && $deliveryId !== '' ? $deliveryId : uniqid();

        return basename('webhook_'.$stub.'.csv');
    }

    private function resolveAvailablePath(string $customer, string $name, string $logChannel, ?string $deliveryId): string
    {
        $disk = Storage::disk('local');
        $dir = self::CSV_STORAGE_DIR.'/'.$customer;
        $base = $dir.'/'.$name;

        if (! $disk->exists($base)) {
            return $base;
        }

        $ext = pathinfo($name, PATHINFO_EXTENSION);
        $stem = $ext !== '' ? substr($name, 0, -1 * (strlen($ext) + 1)) : $name;
        $suffix = $ext !== '' ? '.'.$ext : '';

        for ($i = 1; $i <= 100; $i++) {
            $candidate = $dir.'/'.$stem.'-'.$i.$suffix;
            if (! $disk->exists($candidate)) {
                return $candidate;
            }
        }

        Log::channel($logChannel)->error('Webhook CSV collision retries exhausted', [
            'delivery_id' => $deliveryId,
            'customer' => $customer,
            'name' => $name,
        ]);

        return $dir.'/'.$stem.'-'.uniqid().$suffix;
    }
}
