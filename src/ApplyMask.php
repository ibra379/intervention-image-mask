<?php

declare(strict_types=1);

namespace DialloIbrahima\InterventionMask;

use DialloIbrahima\InterventionMask\Drivers\GdMaskHandler;
use DialloIbrahima\InterventionMask\Drivers\ImagickMaskHandler;
use Imagick;
use Intervention\Image\Interfaces\ImageInterface;
use Intervention\Image\Interfaces\ModifierInterface;

final readonly class ApplyMask implements ModifierInterface
{
    public function __construct(
        private ImageInterface $mask
    ) {}

    public function apply(ImageInterface $image): ImageInterface
    {
        $native = $image->core()->native();

        if ($native instanceof Imagick) {
            return (new ImagickMaskHandler)->apply($image, $this->mask);
        }

        return (new GdMaskHandler)->apply($image, $this->mask);
    }
}
