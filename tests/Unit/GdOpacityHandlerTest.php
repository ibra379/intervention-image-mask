<?php

declare(strict_types=1);

use DialloIbrahima\InterventionMask\Drivers\GdOpacityHandler;
use Intervention\Image\Drivers\Gd\Driver as GdDriver;
use Intervention\Image\ImageManager;

beforeEach(function () {
    $this->manager = new ImageManager(new GdDriver);
    $this->handler = new GdOpacityHandler;
});

it('applies opacity using GD driver', function () {
    $image = $this->manager->create(10, 10)->fill('ff0000');

    $result = $this->handler->apply($image, 0.5);

    expect($result)->toBeInstanceOf(\Intervention\Image\Interfaces\ImageInterface::class);
});

it('handles full opacity', function () {
    $image = $this->manager->create(10, 10)->fill('00ff00');

    $result = $this->handler->apply($image, 1.0);

    expect($result->width())->toBe(10);
    expect($result->height())->toBe(10);
});

it('handles zero opacity', function () {
    $image = $this->manager->create(10, 10)->fill('0000ff');

    $result = $this->handler->apply($image, 0.0);

    expect($result)->toBeInstanceOf(\Intervention\Image\Interfaces\ImageInterface::class);
});
