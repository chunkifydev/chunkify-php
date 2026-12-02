<?php

declare(strict_types=1);

namespace Chunkify\Projects;

use Chunkify\Core\Attributes\Required;
use Chunkify\Core\Concerns\SdkModel;
use Chunkify\Core\Contracts\BaseModel;

/**
 * @phpstan-type PlayerPaletteParamsShape = array{
 *   accent: string, primary: string, secondary: string
 * }
 */
final class PlayerPaletteParams implements BaseModel
{
    /** @use SdkModel<PlayerPaletteParamsShape> */
    use SdkModel;

    /**
     * Accent specifies the colour of progress and active controls, as #rrggbb or #rrggbbaa.
     */
    #[Required]
    public string $accent;

    /**
     * Primary specifies the colour of control icons and text, as #rrggbb or #rrggbbaa.
     */
    #[Required]
    public string $primary;

    /**
     * Secondary specifies the background colour of player buttons, as #rrggbb or #rrggbbaa.
     * Use #00000000 for transparent buttons.
     */
    #[Required]
    public string $secondary;

    /**
     * `new PlayerPaletteParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * PlayerPaletteParams::with(accent: ..., primary: ..., secondary: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new PlayerPaletteParams)->withAccent(...)->withPrimary(...)->withSecondary(...)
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
        string $accent,
        string $primary,
        string $secondary
    ): self {
        $self = new self;

        $self['accent'] = $accent;
        $self['primary'] = $primary;
        $self['secondary'] = $secondary;

        return $self;
    }

    /**
     * Accent specifies the colour of progress and active controls, as #rrggbb or #rrggbbaa.
     */
    public function withAccent(string $accent): self
    {
        $self = clone $this;
        $self['accent'] = $accent;

        return $self;
    }

    /**
     * Primary specifies the colour of control icons and text, as #rrggbb or #rrggbbaa.
     */
    public function withPrimary(string $primary): self
    {
        $self = clone $this;
        $self['primary'] = $primary;

        return $self;
    }

    /**
     * Secondary specifies the background colour of player buttons, as #rrggbb or #rrggbbaa.
     * Use #00000000 for transparent buttons.
     */
    public function withSecondary(string $secondary): self
    {
        $self = clone $this;
        $self['secondary'] = $secondary;

        return $self;
    }
}
