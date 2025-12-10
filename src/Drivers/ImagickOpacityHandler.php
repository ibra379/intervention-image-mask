<?php

declare(strict_types=1);

namespace DialloIbrahima\InterventionMask\Drivers;

use Imagick;
use ImagickException;
use Intervention\Image\Drivers\Imagick\Driver as ImagickDriver;
use Intervention\Image\ImageManager;
use Intervention\Image\Interfaces\ImageInterface;
use RuntimeException;

final class ImagickOpacityHandler
{
    /**
     * @throws ImagickException
     */
    public function apply(ImageInterface $image, float $opacity): ImageInterface
    {
        $nativeImage = $image->core()->native();

        if (! $nativeImage instanceof Imagick) {
            throw new RuntimeException('Expected Imagick instance');
        }

        $imageCore = clone $nativeImage;
        $imageCore->evaluateImage(Imagick::EVALUATE_MULTIPLY, $opacity, Imagick::CHANNEL_ALPHA);

        $manager = new ImageManager(new ImagickDriver);

        return $manager->read($imageCore->getImageBlob());
    }
}
