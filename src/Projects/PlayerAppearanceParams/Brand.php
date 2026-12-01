<?php

declare(strict_types=1);

namespace Chunkify\Projects\PlayerAppearanceParams;

use Chunkify\Core\Attributes\Optional;
use Chunkify\Core\Attributes\Required;
use Chunkify\Core\Concerns\SdkModel;
use Chunkify\Core\Contracts\BaseModel;

/**
 * Brand specifies a logo shown in the control bar. Omit for no logo.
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
     * ImageUrl specifies the control-bar logo.
     * Send a data:image/png, data:image/webp or data:image/jpeg base64 URL to upload a new image, up to 256 KB and 2048 pixels on each side.
     * Send the current image_url to keep the saved image.
     */
    #[Required('image_url')]
    public string $imageURL;

    /**
     * Label specifies the logo's accessible name, such as your company name.
     */
    #[Optional]
    public ?string $label;

    /**
     * LinkUrl specifies an http or https page the logo opens in a new tab. Omit for a logo without a link.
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
     * ImageUrl specifies the control-bar logo.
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
     * Label specifies the logo's accessible name, such as your company name.
     */
    public function withLabel(string $label): self
    {
        $self = clone $this;
        $self['label'] = $label;

        return $self;
    }

    /**
     * LinkUrl specifies an http or https page the logo opens in a new tab. Omit for a logo without a link.
     */
    public function withLinkURL(string $linkURL): self
    {
        $self = clone $this;
        $self['linkURL'] = $linkURL;

        return $self;
    }
}
