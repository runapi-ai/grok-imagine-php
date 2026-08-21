<?php

declare(strict_types=1);

namespace RunApi\GrokImagine\Models;

use RunApi\Core\Support\Payload;

/** Completed segment-map task response returned by run(); segments are guaranteed present. */
readonly class CompletedSegmentMapTaskResponse extends SegmentMapTaskResponse
{
    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(id: Payload::string($raw, 'id'), status: Payload::string($raw, 'status'), error: self::error($raw), segments: self::segments($raw, required: true), raw: $raw);
    }

    public static function fromResponse(SegmentMapTaskResponse $response): self
    {
        return self::fromArray($response->toArray());
    }
}
