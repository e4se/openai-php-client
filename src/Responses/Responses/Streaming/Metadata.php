<?php

declare(strict_types=1);

namespace OpenAI\Responses\Responses\Streaming;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Contracts\ResponseHasMetaInformationContract;
use OpenAI\Responses\Concerns\ArrayAccessible;
use OpenAI\Responses\Concerns\HasMetaInformation;
use OpenAI\Responses\Meta\MetaInformation;
use OpenAI\Testing\Responses\Concerns\Fakeable;

/**
 * @phpstan-type MetadataType array{type: string, response_id: string, sequence_number: int, metadata: array<string, mixed>}
 *
 * @implements ResponseContract<MetadataType>
 */
final class Metadata implements ResponseContract, ResponseHasMetaInformationContract
{
    /**
     * @use ArrayAccessible<MetadataType>
     */
    use ArrayAccessible;

    use Fakeable;
    use HasMetaInformation;

    /**
     * @param  array<string, mixed>  $metadata
     */
    private function __construct(
        public readonly string $type,
        public readonly string $responseId,
        public readonly int $sequenceNumber,
        public readonly array $metadata,
        private readonly MetaInformation $meta,
    ) {}

    /**
     * @param  MetadataType  $attributes
     */
    public static function from(array $attributes, MetaInformation $meta): self
    {
        return new self(
            type: $attributes['type'],
            responseId: $attributes['response_id'],
            sequenceNumber: $attributes['sequence_number'],
            metadata: $attributes['metadata'],
            meta: $meta,
        );
    }

    /**
     * {@inheritDoc}
     */
    public function toArray(): array
    {
        return [
            'type' => $this->type,
            'response_id' => $this->responseId,
            'sequence_number' => $this->sequenceNumber,
            'metadata' => $this->metadata,
        ];
    }
}
