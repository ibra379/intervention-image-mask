<?php

declare(strict_types=1);

use DialloIbrahima\InterventionMask\ApplyMask;
use Intervention\Image\Drivers\Gd\Driver as GdDriver;
use Intervention\Image\ImageManager;

beforeEach(function () {
    $this->manager = new ImageManager(new GdDriver());
});

it('applies mask to an image', function () {
    // Create a 10x10 red image
    $image = $this->manager->create(10, 10)->fill('ff0000');

    // Create a 10x10 mask with semi-transparent pixels
    $mask = $this->manager->create(10, 10)->fill('rgba(0, 0, 0, 0.5)');

    $result = $image->modify(new ApplyMask($mask));

    expect($result)->toBeInstanceOf(\Intervention\Image\Interfaces\ImageInterface::class);
    expect($result->width())->toBe(10);
    expect($result->height())->toBe(10);
});

it('preserves image dimensions after mask application', function () {
    $image = $this->manager->create(100, 50)->fill('0000ff');
    $mask = $this->manager->create(100, 50)->fill('ffffff');

    $result = $image->modify(new ApplyMask($mask));

    expect($result->width())->toBe(100);
    expect($result->height())->toBe(50);
});

it('can apply mask from different image sources', function () {
    $image = $this->manager->create(20, 20)->fill('00ff00');
    $mask = $this->manager->create(20, 20)->fill('000000');

    $result = $image->modify(new ApplyMask($mask));

    expect($result)->toBeInstanceOf(\Intervention\Image\Interfaces\ImageInterface::class);
});
