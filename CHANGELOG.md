# Changelog

## [v0.2.1](https://github.com/runapi-ai/grok-imagine-php/releases/tag/v0.2.1) - 2026-12-17

### Removed
- Remove the retired enable_safety_checker option from request parameter documentation.
  Migration: Omit enable_safety_checker from requests; the API silently ignores it for existing callers.


## [v0.2.0](https://github.com/runapi-ai/grok-imagine-php/releases/tag/v0.2.0) - 2026-09-30

### Changed
- Send request parameters to the service without local validation. Model ids and parameter values the service supports work without an SDK upgrade; static types and enum constants remain for completion.
  Migration: Invalid parameters now throw `ValidationException` built from the service's 400 response, including its status and message, instead of a `ValidationException` thrown locally before the request.


## [v0.1.6](https://github.com/runapi-ai/grok-imagine-php/releases/tag/v0.1.6) - 2026-09-04

### Breaking
- Remove source_task_id and mask_indices from the Image 2.0 direct edit request contract.
  Migration: Replace them with one to five source_image_urls and an aspect_ratio; prompt is optional.

### Added
- Add typed Image 2.0 text-to-image, segment-map, and segment-backed image editing support.
- Accept public image_url inputs for Image 2.0 segment-map requests.

### Changed
- Correct Image 2.0 edit requests to use one to five source_image_urls and an aspect_ratio.

### Deprecated
- Deprecate source_task_id for Image 2.0 segment-map requests.
  Replacement: Send image_url instead; source_task_id remains accepted for compatibility.


## [v0.1.5](https://github.com/runapi-ai/grok-imagine-php/releases/tag/v0.1.5) - 2026-08-25

### Breaking
- Remove source_task_id and mask_indices from the Image 2.0 direct edit request contract.
  Migration: Replace them with one to five source_image_urls and an aspect_ratio; prompt is optional.

### Added
- Add typed Image 2.0 text-to-image, segment-map, and segment-backed image editing support.
- Accept public image_url inputs for Image 2.0 segment-map requests.

### Changed
- Correct Image 2.0 edit requests to use one to five source_image_urls and an aspect_ratio.

### Deprecated
- Deprecate source_task_id for Image 2.0 segment-map requests.
  Replacement: Send image_url instead; source_task_id remains accepted for compatibility.


## [v0.1.4](https://github.com/runapi-ai/grok-imagine-php/releases/tag/v0.1.4) - 2026-08-21

### Added
- Add typed Image 2.0 text-to-image, segment-map, and segment-backed image editing support.


## [v0.1.3](https://github.com/runapi-ai/grok-imagine-php/releases/tag/v0.1.3) - 2026-07-20

### Breaking
- Replace Grok Imagine image-to-video `source_image_urls` with scalar `source_image_url`.
  Migration: Pass the source image as `source_image_url`; keep `reference_image_urls` only for optional Fast reference images.


## [v0.1.2](https://github.com/runapi-ai/grok-imagine-php/releases/tag/v0.1.2) - 2026-07-17

### Changed
- Add Fast text-to-video and image-to-video model support and request metadata.

## [v0.1.1](https://github.com/runapi-ai/grok-imagine-php/releases/tag/v0.1.1) - 2026-07-16

### Changed
- Add `grok-imagine-video-1.5-preview` to the Grok Imagine Composer package request surfaces, contract data, tests, and public README.

## [v0.1.0](https://github.com/runapi-ai/grok-imagine-php/releases/tag/v0.1.0) - 2026-06-25

### Added
- Publish the first RunAPI PHP Composer package release for `runapi-ai/grok-imagine`.
- Include typed PHP client resources, package README, Apache-2.0 license, and Composer CI.
