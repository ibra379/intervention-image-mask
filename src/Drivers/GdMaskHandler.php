<?php

declare(strict_types=1);

namespace DialloIbrahima\InterventionMask\Drivers;

use GdImage;
use Intervention\Image\Drivers\Gd\Driver as GdDriver;
use Intervention\Image\ImageManager;
use Intervention\Image\Interfaces\ImageInterface;
use RuntimeException;

final class GdMaskHandler
{
    public function apply(ImageInterface $image, ImageInterface $mask): ImageInterface
    {
        $width = max(1, $image->width());
        $height = max(1, $image->height());

        $imageCore = $image->core()->native();
        $maskCore = $mask->core()->native();

        if (! $imageCore instanceof GdImage || ! $maskCore instanceof GdImage) {
            throw new RuntimeException('Expected GdImage instances');
        }

        $result = imagecreatetruecolor($width, $height);
        if ($result === false) {
            throw new RuntimeException('Failed to create GD image');
        }

        imagealphablending($result, false);
        imagesavealpha($result, true);

        for ($y = 0; $y < $height; $y++) {
            for ($x = 0; $x < $width; $x++) {
                $imageColor = imagecolorat($imageCore, $x, $y);
                $r = ($imageColor >> 16) & 0xFF;
                $g = ($imageColor >> 8) & 0xFF;
                $b = $imageColor & 0xFF;

                $maskColor = imagecolorat($maskCore, $x, $y);
                $maskAlpha = ($maskColor >> 24) & 0x7F;

                $newColor = imagecolorallocatealpha($result, $r, $g, $b, $maskAlpha);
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
