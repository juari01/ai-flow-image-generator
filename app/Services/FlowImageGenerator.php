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
            ->post($endpoint, $this->payload($prompt));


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
            'X-Client-Data' => config('services.google_flow.client_data'),
            'Accept' => 'application/json',
            'Content-Type' => 'application/json; charset=UTF-8',
            'Origin' => 'https://labs.google',
            'Referer' => 'https://labs.google/',
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(string $prompt): array
    {
        $clientContext = [
            'recaptchaContext' => [
                'token' => config('services.google_flow.recaptcha_token'),
                'applicationType' => 'RECAPTCHA_APPLICATION_TYPE_WEB',
            ],
            'projectId' => config('services.google_flow.project_id'),
            'tool' => config('services.google_flow.tool'),
            'sessionId' => ';' . now()->timestamp,
        ];

        return [
            'clientContext' => $clientContext,
            'mediaGenerationContext' => [
                'batchId' => (string) str()->uuid(),
            ],
            'useNewMedia' => true,
            'requests' => [
                [
                    'clientContext' => $clientContext,
                    'imageModelName' => config('services.google_flow.image_model'),
                    'imageAspectRatio' => config('services.google_flow.aspect_ratio'),
                    'structuredPrompt' => [
                        'parts' => [
                            [
                                'text' => $prompt,
                            ],
                        ],
                    ],
                    'seed' => random_int(100000, 999999),
                    'imageInputs' => [],
                ],
            ],
        ];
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
