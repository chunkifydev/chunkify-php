<?php

declare(strict_types=1);

namespace Chunkify\Projects\PlayerAppearanceParams;

use Chunkify\Core\Attributes\Optional;
use Chunkify\Core\Attributes\Required;
use Chunkify\Core\Concerns\SdkModel;
use Chunkify\Core\Contracts\BaseModel;
use Chunkify\Projects\PlayerAppearanceParams\Watermark\Position;

/**
 * Watermark specifies a logo shown over the video. Omit for no watermark.
 *
 * @phpstan-type WatermarkShape = array{
 *   imageURL: string,
 *   autohide?: bool|null,
 *   offset?: float|null,
 *   opacity?: float|null,
 *   position?: null|Position|value-of<Position>,
 *   size?: float|null,
 * }
 */
final class Watermark implements BaseModel
{
    /** @use SdkModel<WatermarkShape> */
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
     * @var value-of<Position>|null $position
     */
    #[Optional(enum: Position::class)]
    public ?string $position;

    /**
     * Size specifies the watermark's size, as a percentage of its default size, which is 10% of the player's smaller side.
     * For example, 50 shows it at half size and 120 at 120%.
     * From 1 to 300. Defaults to 100.
     */
    #[Optional]
    public ?float $size;

    /**
     * `new Watermark()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Watermark::with(imageURL: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Watermark)->withImageURL(...)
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
     * @param Position|value-of<Position>|null $position
     */
    public static function with(
        string $imageURL,
        ?bool $autohide = null,
        ?float $offset = null,
        ?float $opacity = null,
        Position|string|null $position = null,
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
     * @param Position|value-of<Position> $position
     */
    public function withPosition(Position|string $position): self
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
