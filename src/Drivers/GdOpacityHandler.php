<?php

declare(strict_types=1);

namespace DialloIbrahima\InterventionMask\Drivers;

use GdImage;
use Intervention\Image\Drivers\Gd\Driver as GdDriver;
use Intervention\Image\ImageManager;
use Intervention\Image\Interfaces\ImageInterface;
use RuntimeException;

final class GdOpacityHandler
{
    public function apply(ImageInterface $image, float $opacity): ImageInterface
    {
        $width = max(1, $image->width());
        $height = max(1, $image->height());

        $imageCore = $image->core()->native();

        if (! $imageCore instanceof GdImage) {
            throw new RuntimeException('Expected GdImage instance');
        }

        $result = imagecreatetruecolor($width, $height);
        if ($result === false) {
            throw new RuntimeException('Failed to create GD image');
        }

        imagealphablending($result, false);
        imagesavealpha($result, true);

        $additionalAlpha = (int) ((1 - $opacity) * 127);

        for ($y = 0; $y < $height; $y++) {
            for ($x = 0; $x < $width; $x++) {
                $color = imagecolorat($imageCore, $x, $y);
                $r = ($color >> 16) & 0xFF;
                $g = ($color >> 8) & 0xFF;
                $b = $color & 0xFF;
                $existingAlpha = ($color >> 24) & 0x7F;

                $newAlpha = min(127, $existingAlpha + $additionalAlpha);

                $newColor = imagecolorallocatealpha($result, $r, $g, $b, $newAlpha);
                if ($newColor !== false) {
                    imagesetpixel($result, $x, $y, $newColor);
                }
            }
        }

        $manager = new ImageManager(new GdDriver);

        ob_start();
        imagepng($result);
        $pngData = ob_get_clean();
        imagedestroy($result);

        return $manager->read($pngData);
    }
}
