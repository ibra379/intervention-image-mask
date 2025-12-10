<?php

declare(strict_types=1);

namespace DialloIbrahima\InterventionMask\Drivers;

use Imagick;
use ImagickException;
use Intervention\Image\Drivers\Imagick\Driver as ImagickDriver;
use Intervention\Image\ImageManager;
use Intervention\Image\Interfaces\ImageInterface;
use RuntimeException;

final class ImagickMaskHandler
{
    /**
     * @throws ImagickException
     */
    public function apply(ImageInterface $image, ImageInterface $mask): ImageInterface
    {
        $nativeImage = $image->core()->native();
        $nativeMask = $mask->core()->native();

        if (! $nativeImage instanceof Imagick || ! $nativeMask instanceof Imagick) {
            throw new RuntimeException('Expected Imagick instances');
        }

        $imageCore = clone $nativeImage;
        $imageCore->compositeImage($nativeMask, Imagick::COMPOSITE_DSTIN, 0, 0);

        $manager = new ImageManager(new ImagickDriver);

        return $manager->read($imageCore->getImageBlob());
    }
}
