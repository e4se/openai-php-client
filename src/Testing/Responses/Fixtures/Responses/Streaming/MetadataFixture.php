<?php

namespace OpenAI\Testing\Responses\Fixtures\Responses\Streaming;

final class MetadataFixture
{
    public const ATTRIBUTES = [
        'type' => 'response.metadata',
        'response_id' => 'resp_123',
        'sequence_number' => 10,
        'metadata' => [
            'openai_chatgpt_moderation_metadata' => [
                'prompt' => [
                    'omnimod' => [
                        'protection_type' => 'omnimod',
                        'outputs' => [['results' => [], 'is_blocked' => false]],
                    ],
                ],
                'generation' => [],
                'tool_call' => [],
                'tool_response' => [],
            ],
        ],
    ];
}
