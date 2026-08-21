<?php

declare(strict_types=1);

namespace RunApi\GrokImagine\Models;

use RunApi\Core\Models\BaseModel;
use RunApi\Core\Support\Payload;

/** Editable segment-map result metadata. */
readonly class Segment extends BaseModel
{
    /** @param array<string, mixed> $raw */
    public function __construct(public string $url, public ?string $name = null, public ?int $index = null, array $raw = [])
    {
        parent::__construct($raw === [] ? ['url' => $url, 'name' => $name, 'index' => $index] : $raw);
    }

    /** @param array<string, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            url: Payload::string($raw, 'url'),
            name: Payload::optionalString($raw, 'name'),
            index: isset($raw['index']) ? Payload::int($raw, 'index') : null,
            raw: $raw,
        );
    }
}
