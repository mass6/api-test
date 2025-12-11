<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class JsonApiFilterMeta
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $filters = $request->query('filter', []);

        if (empty($filters)) {
            return $response;
        }

        $contentType = $response->headers->get('Content-Type', '');
        if (! str_contains($contentType, 'application/vnd.api+json')) {
            return $response;
        }

        $content = $response->getContent();
        $data = json_decode($content, true);

        if (json_last_error() !== JSON_ERROR_NONE || ! is_array($data)) {
            return $response;
        }

        if (! isset($data['meta'])) {
            $data['meta'] = [];
        }

        $data['meta']['filter'] = $this->normalizeFilters($filters);

        $response->setContent(json_encode($data, JSON_UNESCAPED_SLASHES));

        return $response;
    }

    /**
     * Normalize filters to always include the operator.
     */
    private function normalizeFilters(array $filters): array
    {
        $normalized = [];

        foreach ($filters as $field => $value) {
            if (is_array($value)) {
                $normalized[$field] = $value;
            } else {
                $normalized[$field] = ['eq' => $value];
            }
        }

        return $normalized;
    }
}
