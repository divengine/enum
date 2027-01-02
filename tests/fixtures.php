<?php

namespace divengine\tests;

use divengine\enum;

// The taxonomy of docs/Example of Divengine PHP Enum.md

abstract class Temperature extends enum
{
    public function advice(): string
    {
        return 'Unknown';
    }
}

class ExtremeTemperature extends Temperature {}

class FIRE extends ExtremeTemperature
{
    public function advice(): string
    {
        return 'Call the fire department';
    }
}

class NormalTemperature extends Temperature {}

class HOT extends NormalTemperature
{
    public $value = 'hot';

    public function advice(): string
    {
        return 'Drink water';
    }
}

class COOL extends NormalTemperature {}

class LEVEL extends NormalTemperature
{
    public $value = 3;
}

class LIST_VALUE extends NormalTemperature
{
    public $value = ['a', 'b'];
}
