<?php

declare(strict_types=1);

namespace RunApi\GrokImagine\Resources;

use RunApi\Core\Http\HttpClient;
use RunApi\Core\Models\TaskCreateResponse;
use RunApi\Core\RequestOptions;
use RunApi\Core\Resources\TypedConfiguredResource;
use RunApi\GrokImagine\Models\CompletedSegmentMapTaskResponse;
use RunApi\GrokImagine\Models\SegmentMapTaskResponse;
use RunApi\GrokImagine\Types;

/**
 * Creates an editable segmentation map from a public image URL.
 * The source_task_id input remains accepted for compatibility; use image_url instead when available.
 */
readonly class SegmentMap extends TypedConfiguredResource
{
    /**
     * @param array{
     *   model: string,
     *   image_url?: string,
     *   source_task_id?: string,
     *   callback_url?: string
     * } $params
     */
    public function create(array $params, ?RequestOptions $options = null): TaskCreateResponse
    {
        return parent::create($params, $options);
    }

    public function get(string $id, ?RequestOptions $options = null): SegmentMapTaskResponse
    {
        $response = parent::get($id, $options);

        /** @var SegmentMapTaskResponse $response */
        return $response;
    }

    /**
     * @param array{
     *   model: string,
     *   image_url?: string,
     *   source_task_id?: string,
     *   callback_url?: string
     * } $params
     */
    public function run(array $params, ?RequestOptions $options = null): CompletedSegmentMapTaskResponse
    {
        $response = parent::run($params, $options);

        /** @var CompletedSegmentMapTaskResponse $response */
        return $response;
    }

    public static function fromHttp(HttpClient $http): self
    {
        return new self(
            $http,
            '/api/v1/grok_imagine/segment_map',
            'grok-imagine/segment-map',
            SegmentMapTaskResponse::class,
            CompletedSegmentMapTaskResponse::class,
            Types::SEGMENT_MAP_MODELS,
            'segment-map',
            SegmentMapTaskResponse::class,
            CompletedSegmentMapTaskResponse::class,
        );
    }
}
