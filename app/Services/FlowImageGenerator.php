<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class FlowImageGenerator
{
    /**
     * @param array<int, string> $referenceImages
     *
     * @return array<int, string>
     */
    public function generate(string $prompt, array $referenceImages = []): array
    {
        $endpoint = config('services.google_flow.endpoint');

        if (blank($endpoint)) {
            return $this->mockImages($prompt);
        }

        $response = Http::timeout(120)
            ->withHeaders($this->headers())
            ->post($endpoint, [
                'prompt' => $prompt,
                'reference_images' => $referenceImages,
            ]);

        $response->throw();

        return $this->extractImageUrls($response->json());
    }

    /**
     * @return array<string, string>
     */
    private function headers(): array
    {
        return array_filter([
            'Authorization' => config('services.google_flow.authorization'),
            'Cookie' => config('services.google_flow.cookie'),
            'Accept' => 'application/json',
        ]);
    }

    /**
     * @param array<string, mixed>|null $payload
     *
     * @return array<int, string>
     */
    private function extractImageUrls(?array $payload): array
    {
        if (! is_array($payload)) {
            return [];
        }

        return collect($payload['images'] ?? [])
            ->filter(fn ($image) => is_string($image))
            ->values()
            ->all();
    }

    /**
     * @return array<int, string>
     */
    private function mockImages(string $prompt): array
    {
        return [
            'https://picsum.photos/seed/' . md5($prompt . '-1') . '/512/512',
            'https://picsum.photos/seed/' . md5($prompt . '-2') . '/512/512',
        ];
    }
}
