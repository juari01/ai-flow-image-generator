<?php

namespace App\Services;

class FlowImageGenerator
{
    /**
     * @param array<int, string> $referenceImages
     *
     * @return array<int, string>
     */
    public function generate(string $prompt, array $referenceImages = []): array
    {
        return [
            'https://picsum.photos/seed/' . md5($prompt . '-1') . '/512/512',
            'https://picsum.photos/seed/' . md5($prompt . '-2') . '/512/512',
        ];
    }
}
