<?php

declare(strict_types=1);

namespace DialloIbrahima\InterventionMask;

use DialloIbrahima\InterventionMask\Drivers\GdOpacityHandler;
use DialloIbrahima\InterventionMask\Drivers\ImagickOpacityHandler;
use Imagick;
use Intervention\Image\Interfaces\ImageInterface;
use Intervention\Image\Interfaces\ModifierInterface;

final readonly class SetOpacity implements ModifierInterface
{
    public function __construct(
        private float $opacity
    ) {}

    public function apply(ImageInterface $image): ImageInterface
    {
        $native = $image->core()->native();

        if ($native instanceof Imagick) {
            return (new ImagickOpacityHandler)->apply($image, $this->opacity);
        }

        return (new GdOpacityHandler)->apply($image, $this->opacity);
    }
}
