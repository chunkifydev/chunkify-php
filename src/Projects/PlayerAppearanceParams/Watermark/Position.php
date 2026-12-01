<?php

declare(strict_types=1);

namespace Chunkify\Projects\PlayerAppearanceParams\Watermark;

/**
 * Position specifies the corner that holds the watermark. Defaults to top-right.
 */
enum Position: string
{
    case TOP_LEFT = 'top-left';

    case TOP_RIGHT = 'top-right';

    case BOTTOM_LEFT = 'bottom-left';

    case BOTTOM_RIGHT = 'bottom-right';
}
