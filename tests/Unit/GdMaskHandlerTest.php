<?php

declare(strict_types=1);

use DialloIbrahima\InterventionMask\Drivers\GdMaskHandler;
use Intervention\Image\Drivers\Gd\Driver as GdDriver;
use Intervention\Image\ImageManager;

beforeEach(function () {
    $this->manager = new ImageManager(new GdDriver);
    $this->handler = new GdMaskHandler;
});

it('applies mask using GD driver', function () {
    $image = $this->manager->create(10, 10)->fill('ff0000');
    $mask = $this->manager->create(10, 10)->fill('ffffff');

    $result = $this->handler->apply($image, $mask);

    expect($result)->toBeInstanceOf(\Intervention\Image\Interfaces\ImageInterface::class);
});

it('handles different mask colors', function () {
    $image = $this->manager->create(10, 10)->fill('00ff00');
    $mask = $this->manager->create(10, 10)->fill('000000');

    $result = $this->handler->apply($image, $mask);

    expect($result->width())->toBe(10);
    expect($result->height())->toBe(10);
});
