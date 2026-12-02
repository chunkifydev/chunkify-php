<?php

declare(strict_types=1);

namespace Chunkify\Projects;

use Chunkify\Core\Attributes\Optional;
use Chunkify\Core\Attributes\Required;
use Chunkify\Core\Concerns\SdkModel;
use Chunkify\Core\Contracts\BaseModel;

/**
 * @phpstan-type PlayerWatermarkParamsShape = array{
 *   imageURL: string,
 *   autohide?: bool|null,
 *   offset?: float|null,
 *   opacity?: float|null,
 *   position?: null|PlayerWatermarkPosition|value-of<PlayerWatermarkPosition>,
 *   size?: float|null,
 * }
 */
final class PlayerWatermarkParams implements BaseModel
{
    /** @use SdkModel<PlayerWatermarkParamsShape> */
    use SdkModel;

    /**
     * ImageUrl specifies the watermark image.
     * Send a data:image/png, data:image/webp or data:image/jpeg base64 URL to upload a new image, up to 256 KB and 2048 pixels on each side.
     * Send the current image_url to keep the saved image.
     */
    #[Required('image_url')]
    public string $imageURL;

    /**
     * Autohide specifies whether the watermark hides with the player controls. Defaults to false.
     */
    #[Optional]
    public ?bool $autohide;

    /**
     * Offset specifies the watermark's distance from its corner, as a percentage of the player's smaller side.
     * From 0 to 20. Defaults to 3.
     */
    #[Optional]
    public ?float $offset;

    /**
     * Opacity specifies the watermark's opacity, from 0 (invisible) to 1 (opaque). Defaults to 1.
     */
    #[Optional]
    public ?float $opacity;

    /**
     * Position specifies the corner that holds the watermark. Defaults to top-right.
     *
     * @var value-of<PlayerWatermarkPosition>|null $position
     */
    #[Optional(enum: PlayerWatermarkPosition::class)]
    public ?string $position;

    /**
     * Size specifies the watermark's size, as a percentage of its default size, which is 10% of the player's smaller side.
     * For example, 50 shows it at half size and 120 at 120%.
     * From 1 to 300. Defaults to 100.
     */
    #[Optional]
    public ?float $size;

    /**
     * `new PlayerWatermarkParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * PlayerWatermarkParams::with(imageURL: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new PlayerWatermarkParams)->withImageURL(...)
     * ```
     */
    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param PlayerWatermarkPosition|value-of<PlayerWatermarkPosition>|null $position
     */
    public static function with(
        string $imageURL,
        ?bool $autohide = null,
        ?float $offset = null,
        ?float $opacity = null,
        PlayerWatermarkPosition|string|null $position = null,
        ?float $size = null,
    ): self {
        $self = new self;

        $self['imageURL'] = $imageURL;

        null !== $autohide && $self['autohide'] = $autohide;
        null !== $offset && $self['offset'] = $offset;
        null !== $opacity && $self['opacity'] = $opacity;
        null !== $position && $self['position'] = $position;
        null !== $size && $self['size'] = $size;

        return $self;
    }

    /**
     * ImageUrl specifies the watermark image.
     * Send a data:image/png, data:image/webp or data:image/jpeg base64 URL to upload a new image, up to 256 KB and 2048 pixels on each side.
     * Send the current image_url to keep the saved image.
     */
    public function withImageURL(string $imageURL): self
    {
        $self = clone $this;
        $self['imageURL'] = $imageURL;

        return $self;
    }

    /**
     * Autohide specifies whether the watermark hides with the player controls. Defaults to false.
     */
    public function withAutohide(bool $autohide): self
    {
        $self = clone $this;
        $self['autohide'] = $autohide;

        return $self;
    }

    /**
     * Offset specifies the watermark's distance from its corner, as a percentage of the player's smaller side.
     * From 0 to 20. Defaults to 3.
     */
    public function withOffset(float $offset): self
    {
        $self = clone $this;
        $self['offset'] = $offset;

        return $self;
    }

    /**
     * Opacity specifies the watermark's opacity, from 0 (invisible) to 1 (opaque). Defaults to 1.
     */
    public function withOpacity(float $opacity): self
    {
        $self = clone $this;
        $self['opacity'] = $opacity;

        return $self;
    }

    /**
     * Position specifies the corner that holds the watermark. Defaults to top-right.
     *
     * @param PlayerWatermarkPosition|value-of<PlayerWatermarkPosition> $position
     */
    public function withPosition(PlayerWatermarkPosition|string $position): self
    {
        $self = clone $this;
        $self['position'] = $position;

        return $self;
    }

    /**
     * Size specifies the watermark's size, as a percentage of its default size, which is 10% of the player's smaller side.
     * For example, 50 shows it at half size and 120 at 120%.
     * From 1 to 300. Defaults to 100.
     */
    public function withSize(float $size): self
    {
        $self = clone $this;
        $self['size'] = $size;

        return $self;
    }
}
