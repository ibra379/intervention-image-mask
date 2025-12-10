<?php

declare(strict_types=1);

use DialloIbrahima\InterventionMask\SetOpacity;
use Intervention\Image\Drivers\Gd\Driver as GdDriver;
use Intervention\Image\ImageManager;

beforeEach(function () {
    $this->manager = new ImageManager(new GdDriver);
});

it('applies opacity to an image', function () {
    $image = $this->manager->create(10, 10)->fill('ff0000');

    $result = $image->modify(new SetOpacity(0.5));

    expect($result)->toBeInstanceOf(\Intervention\Image\Interfaces\ImageInterface::class);
    expect($result->width())->toBe(10);
    expect($result->height())->toBe(10);
});

it('applies full opacity', function () {
    $image = $this->manager->create(10, 10)->fill('00ff00');

    $result = $image->modify(new SetOpacity(1.0));

    expect($result)->toBeInstanceOf(\Intervention\Image\Interfaces\ImageInterface::class);
});

it('applies zero opacity', function () {
    $image = $this->manager->create(10, 10)->fill('0000ff');

    $result = $image->modify(new SetOpacity(0.0));

    expect($result)->toBeInstanceOf(\Intervention\Image\Interfaces\ImageInterface::class);
});

it('preserves image dimensions after opacity change', function () {
    $image = $this->manager->create(100, 50)->fill('ffff00');

    $result = $image->modify(new SetOpacity(0.75));

    expect($result->width())->toBe(100);
    expect($result->height())->toBe(50);
});

it('handles various opacity values', function (float $opacity) {
    $image = $this->manager->create(10, 10)->fill('ff00ff');

    $result = $image->modify(new SetOpacity($opacity));

    expect($result)->toBeInstanceOf(\Intervention\Image\Interfaces\ImageInterface::class);
})->with([0.0, 0.25, 0.5, 0.75, 1.0]);
