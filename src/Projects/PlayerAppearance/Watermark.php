<?php

declare(strict_types=1);

namespace Chunkify\Projects\PlayerAppearance;

use Chunkify\Core\Attributes\Required;
use Chunkify\Core\Concerns\SdkModel;
use Chunkify\Core\Contracts\BaseModel;
use Chunkify\Projects\PlayerAppearance\Watermark\Position;

/**
 * Watermark specifies the logo shown over the video. Omitted when the Project has none.
 *
 * @phpstan-type WatermarkShape = array{
 *   autohide: bool,
 *   imageURL: string,
 *   offset: float,
 *   opacity: float,
 *   position: Position|value-of<Position>,
 *   size: float,
 * }
 */
final class Watermark implements BaseModel
{
    /** @use SdkModel<WatermarkShape> */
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
     * @var value-of<Position> $position
     */
    #[Required(enum: Position::class)]
    public string $position;

    /**
     * Size specifies the watermark's size, as a percentage of its default size.
     */
    #[Required]
    public float $size;

    /**
     * `new Watermark()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Watermark::with(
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
     * (new Watermark)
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
     * @param Position|value-of<Position> $position
     */
    public static function with(
        bool $autohide,
        string $imageURL,
        float $offset,
        float $opacity,
        Position|string $position,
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
     * @param Position|value-of<Position> $position
     */
    public function withPosition(Position|string $position): self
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
