<?php

declare(strict_types=1);

namespace Chunkify\Projects\PlayerAppearance;

use Chunkify\Core\Attributes\Optional;
use Chunkify\Core\Attributes\Required;
use Chunkify\Core\Concerns\SdkModel;
use Chunkify\Core\Contracts\BaseModel;

/**
 * Brand specifies the logo shown in the control bar. Omitted when the Project has none.
 *
 * @phpstan-type BrandShape = array{
 *   imageURL: string, label?: string|null, linkURL?: string|null
 * }
 */
final class Brand implements BaseModel
{
    /** @use SdkModel<BrandShape> */
    use SdkModel;

    /**
     * ImageUrl specifies the URL of the control-bar logo, served by Chunkify's CDN.
     */
    #[Required('image_url')]
    public string $imageURL;

    /**
     * Label specifies the logo's accessible name. Omitted when not set.
     */
    #[Optional]
    public ?string $label;

    /**
     * LinkUrl specifies the page the logo opens in a new tab. Omitted when the logo has no link.
     */
    #[Optional('link_url')]
    public ?string $linkURL;

    /**
     * `new Brand()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Brand::with(imageURL: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Brand)->withImageURL(...)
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
     */
    public static function with(
        string $imageURL,
        ?string $label = null,
        ?string $linkURL = null
    ): self {
        $self = new self;

        $self['imageURL'] = $imageURL;

        null !== $label && $self['label'] = $label;
        null !== $linkURL && $self['linkURL'] = $linkURL;

        return $self;
    }

    /**
     * ImageUrl specifies the URL of the control-bar logo, served by Chunkify's CDN.
     */
    public function withImageURL(string $imageURL): self
    {
        $self = clone $this;
        $self['imageURL'] = $imageURL;

        return $self;
    }

    /**
     * Label specifies the logo's accessible name. Omitted when not set.
     */
    public function withLabel(string $label): self
    {
        $self = clone $this;
        $self['label'] = $label;

        return $self;
    }

    /**
     * LinkUrl specifies the page the logo opens in a new tab. Omitted when the logo has no link.
     */
    public function withLinkURL(string $linkURL): self
    {
        $self = clone $this;
        $self['linkURL'] = $linkURL;

        return $self;
    }
}
