<?php

declare(strict_types=1);

namespace Chunkify\Projects;

use Chunkify\Core\Attributes\Required;
use Chunkify\Core\Concerns\SdkModel;
use Chunkify\Core\Contracts\BaseModel;

/**
 * @phpstan-type PlayerWatermarkShape = array{
 *   autohide: bool,
 *   imageURL: string,
 *   offset: float,
 *   opacity: float,
 *   position: PlayerWatermarkPosition|value-of<PlayerWatermarkPosition>,
 *   size: float,
 * }
 */
final class PlayerWatermark implements BaseModel
{
    /** @use SdkModel<PlayerWatermarkShape> */
    use SdkModel;

    /**
     * Autohide specifies whether the watermark hides with the player controls.
     */
    #[Required]
    public bool $autohide;

    /**
     * ImageUrl specifies the URL of the watermark image, served by Chunkify's CDN.
     */
    #[Required('image_url')]
    public string $imageURL;

    /**
     * Offset specifies the watermark's distance from its corner, as a percentage of the player's smaller side.
     */
    #[Required]
    public float $offset;

    /**
     * Opacity specifies the watermark's opacity, from 0 to 1.
     */
    #[Required]
    public float $opacity;

    /**
     * Position specifies the corner that holds the watermark.
     *
     * @var value-of<PlayerWatermarkPosition> $position
     */
    #[Required(enum: PlayerWatermarkPosition::class)]
    public string $position;

    /**
     * Size specifies the watermark's size, as a percentage of its default size.
     */
    #[Required]
    public float $size;

    /**
     * `new PlayerWatermark()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * PlayerWatermark::with(
     *   autohide: ...,
     *   imageURL: ...,
     *   offset: ...,
     *   opacity: ...,
     *   position: ...,
     *   size: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new PlayerWatermark)
     *   ->withAutohide(...)
     *   ->withImageURL(...)
     *   ->withOffset(...)
     *   ->withOpacity(...)
     *   ->withPosition(...)
     *   ->withSize(...)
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
     * @param PlayerWatermarkPosition|value-of<PlayerWatermarkPosition> $position
     */
    public static function with(
        bool $autohide,
        string $imageURL,
        float $offset,
        float $opacity,
        PlayerWatermarkPosition|string $position,
        float $size,
    ): self {
        $self = new self;

        $self['autohide'] = $autohide;
        $self['imageURL'] = $imageURL;
        $self['offset'] = $offset;
        $self['opacity'] = $opacity;
        $self['position'] = $position;
        $self['size'] = $size;

        return $self;
    }

    /**
     * Autohide specifies whether the watermark hides with the player controls.
     */
    public function withAutohide(bool $autohide): self
    {
        $self = clone $this;
        $self['autohide'] = $autohide;

        return $self;
    }

    /**
     * ImageUrl specifies the URL of the watermark image, served by Chunkify's CDN.
     */
    public function withImageURL(string $imageURL): self
    {
        $self = clone $this;
        $self['imageURL'] = $imageURL;

        return $self;
    }

    /**
     * Offset specifies the watermark's distance from its corner, as a percentage of the player's smaller side.
     */
    public function withOffset(float $offset): self
    {
        $self = clone $this;
        $self['offset'] = $offset;

        return $self;
    }

    /**
     * Opacity specifies the watermark's opacity, from 0 to 1.
     */
    public function withOpacity(float $opacity): self
    {
        $self = clone $this;
        $self['opacity'] = $opacity;

        return $self;
    }

    /**
     * Position specifies the corner that holds the watermark.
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
     * Size specifies the watermark's size, as a percentage of its default size.
     */
    public function withSize(float $size): self
    {
        $self = clone $this;
        $self['size'] = $size;

        return $self;
    }
}
