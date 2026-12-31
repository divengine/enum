# Example of Divengine PHP Enum

This example shows a small taxonomy and how to type hint groups of values.

```php
<?php

namespace MyEnums;

use divengine\enum;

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
class ICE extends ExtremeTemperature
{
    public function advice(): string
    {
        return 'Warm up';
    }
}

class NormalTemperature extends Temperature {}
class HOT extends NormalTemperature
{
    public function advice(): string
    {
        return 'Drink water';
    }
}
class COOL extends NormalTemperature {}
class COLD extends NormalTemperature
{
    public function advice(): string
    {
        return 'Wear a coat';
    }
}
```

Usage with type hints:

```php
<?php

use MyEnums\Temperature;
use MyEnums\HOT;

function whatShouldIDo(Temperature $temperature): string
{
    return $temperature->advice();
}

echo whatShouldIDo(new HOT());
```

Custom values:

```php
<?php

class HOT extends NormalTemperature
{
    public $value = 'hot';
}

echo (string) new HOT(); // hot
```
