<?php

declare(strict_types=1);

namespace Chunkify\Projects;

use Chunkify\Core\Attributes\Optional;
use Chunkify\Core\Concerns\SdkModel;
use Chunkify\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type PlayerBrandParamsShape from \Chunkify\Projects\PlayerBrandParams
 * @phpstan-import-type PlayerPaletteParamsShape from \Chunkify\Projects\PlayerPaletteParams
 * @phpstan-import-type PlayerWatermarkParamsShape from \Chunkify\Projects\PlayerWatermarkParams
 *
 * @phpstan-type PlayerAppearanceParamsShape = array{
 *   brand?: null|PlayerBrandParams|PlayerBrandParamsShape,
 *   dark?: null|PlayerPaletteParams|PlayerPaletteParamsShape,
 *   hiddenControls?: list<PlayerControl|value-of<PlayerControl>>|null,
 *   light?: null|PlayerPaletteParams|PlayerPaletteParamsShape,
 *   mode?: null|PlayerThemeMode|value-of<PlayerThemeMode>,
 *   watermark?: null|PlayerWatermarkParams|PlayerWatermarkParamsShape,
 * }
 */
final class PlayerAppearanceParams implements BaseModel
{
    /** @use SdkModel<PlayerAppearanceParamsShape> */
    use SdkModel;

    /**
     * Brand specifies a logo shown in the control bar. Omit for no logo.
     */
    #[Optional]
    public ?PlayerBrandParams $brand;

    /**
     * Dark specifies the player colours in dark mode. Omit to use the default dark colours.
     */
    #[Optional]
    public ?PlayerPaletteParams $dark;

    /**
     * HiddenControls lists the player buttons to hide. Defaults to ["pip"].
     * Other buttons appear when the browser and video support them.
     *
     * @var list<value-of<PlayerControl>>|null $hiddenControls
     */
    #[Optional('hidden_controls', list: PlayerControl::class)]
    public ?array $hiddenControls;

    /**
     * Light specifies the player colours in light mode. Omit to use the default light colours.
     */
    #[Optional]
    public ?PlayerPaletteParams $light;

    /**
     * Mode specifies which palette the player uses. auto follows the viewer's system setting.
     * An embed can override it with its theme URL parameter. Defaults to auto.
     *
     * @var value-of<PlayerThemeMode>|null $mode
     */
    #[Optional(enum: PlayerThemeMode::class)]
    public ?string $mode;

    /**
     * Watermark specifies a logo shown over the video. Omit for no watermark.
     */
    #[Optional]
    public ?PlayerWatermarkParams $watermark;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param PlayerBrandParams|PlayerBrandParamsShape|null $brand
     * @param PlayerPaletteParams|PlayerPaletteParamsShape|null $dark
     * @param list<PlayerControl|value-of<PlayerControl>>|null $hiddenControls
     * @param PlayerPaletteParams|PlayerPaletteParamsShape|null $light
     * @param PlayerThemeMode|value-of<PlayerThemeMode>|null $mode
     * @param PlayerWatermarkParams|PlayerWatermarkParamsShape|null $watermark
     */
    public static function with(
        PlayerBrandParams|array|null $brand = null,
        PlayerPaletteParams|array|null $dark = null,
        ?array $hiddenControls = null,
        PlayerPaletteParams|array|null $light = null,
        PlayerThemeMode|string|null $mode = null,
        PlayerWatermarkParams|array|null $watermark = null,
    ): self {
        $self = new self;

        null !== $brand && $self['brand'] = $brand;
        null !== $dark && $self['dark'] = $dark;
        null !== $hiddenControls && $self['hiddenControls'] = $hiddenControls;
        null !== $light && $self['light'] = $light;
        null !== $mode && $self['mode'] = $mode;
        null !== $watermark && $self['watermark'] = $watermark;

        return $self;
    }

    /**
     * Brand specifies a logo shown in the control bar. Omit for no logo.
     *
     * @param PlayerBrandParams|PlayerBrandParamsShape $brand
     */
    public function withBrand(PlayerBrandParams|array $brand): self
    {
        $self = clone $this;
        $self['brand'] = $brand;

        return $self;
    }

    /**
     * Dark specifies the player colours in dark mode. Omit to use the default dark colours.
     *
     * @param PlayerPaletteParams|PlayerPaletteParamsShape $dark
     */
    public function withDark(PlayerPaletteParams|array $dark): self
    {
        $self = clone $this;
        $self['dark'] = $dark;

        return $self;
    }

    /**
     * HiddenControls lists the player buttons to hide. Defaults to ["pip"].
     * Other buttons appear when the browser and video support them.
     *
     * @param list<PlayerControl|value-of<PlayerControl>> $hiddenControls
     */
    public function withHiddenControls(array $hiddenControls): self
    {
        $self = clone $this;
        $self['hiddenControls'] = $hiddenControls;

        return $self;
    }

    /**
     * Light specifies the player colours in light mode. Omit to use the default light colours.
     *
     * @param PlayerPaletteParams|PlayerPaletteParamsShape $light
     */
    public function withLight(PlayerPaletteParams|array $light): self
    {
        $self = clone $this;
        $self['light'] = $light;

        return $self;
    }

    /**
     * Mode specifies which palette the player uses. auto follows the viewer's system setting.
     * An embed can override it with its theme URL parameter. Defaults to auto.
     *
     * @param PlayerThemeMode|value-of<PlayerThemeMode> $mode
     */
    public function withMode(PlayerThemeMode|string $mode): self
    {
        $self = clone $this;
        $self['mode'] = $mode;

        return $self;
    }

    /**
     * Watermark specifies a logo shown over the video. Omit for no watermark.
     *
     * @param PlayerWatermarkParams|PlayerWatermarkParamsShape $watermark
     */
    public function withWatermark(PlayerWatermarkParams|array $watermark): self
    {
        $self = clone $this;
        $self['watermark'] = $watermark;

        return $self;
    }
}
