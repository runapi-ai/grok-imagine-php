<?php

declare(strict_types=1);

namespace RunApi\GrokImagine\Models;

use RunApi\Core\Models\TaskResponse;
use RunApi\Core\Support\Payload;

/** Async segment-map task response with editable segment results. */
readonly class SegmentMapTaskResponse extends TaskResponse
{
    /**
     * @param list<Segment> $segments
     * @param array<string, mixed> $raw
     */
    public function __construct(?string $id, string $status, ?string $error = null, public array $segments = [], array $raw = [])
    {
        parent::__construct(id: $id, status: $status, error: $error, raw: $raw === [] ? ['id' => $id, 'status' => $status, 'error' => $error, 'segments' => array_map(static fn (Segment $segment): array => $segment->toArray(), $segments)] : $raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(id: Payload::string($raw, 'id'), status: Payload::string($raw, 'status'), error: self::error($raw), segments: self::segments($raw), raw: $raw);
    }

    /**
     * @param array<string, mixed> $raw
     * @return list<Segment>
     */
    protected static function segments(array $raw, bool $required = false): array
    {
        return Payload::listOf($raw, 'segments', Segment::fromArray(...), $required);
    }
}
