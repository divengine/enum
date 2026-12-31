# Divengine PHP Enum

Divengine PHP Enum provides a minimal class-based enum pattern for PHP. It was
created before PHP 8.1 introduced native enums, and it focuses on inheritance
and behavior rather than language-level enum features.

## Context

Before PHP 8.1, enums were not part of the language. This library offered a
structured way to model groups of values using classes and type hints. With
PHP 8.1+, native enums are the preferred choice for new projects, but this
library remains useful for older PHP versions and for class hierarchies.

## How it works

- Each enum is a class that extends `divengine\enum`.
- Instances are regular objects and can be type hinted.
- `getValue()` returns the value for the instance.
- If `$value` is not set, `getValue()` defaults to the class name.
- `__toString()` returns `getValue()`.
- `enum::instance()` returns a new instance of the concrete class.

## Taxonomies with inheritance

You can build a hierarchy of enums and use `instanceof` to test membership.

```php
<?php

use divengine\enum;

abstract class Temperature extends enum {}
class ExtremeTemperature extends Temperature {}
class FIRE extends ExtremeTemperature {}
class ICE extends ExtremeTemperature {}
```

## Custom values

```php
<?php

class HOT extends Temperature
{
    public $value = 'hot';
}
```

## Limitations

- No `cases()` list or reflection helpers.
- No backed enums or strict language enforcement.
- Instances are objects, not native enum cases.

## Native PHP enums

PHP 8.1+ provides native enums. This library does not replace them. If you need
class-based hierarchies or want to keep legacy patterns, you can map native
enums manually through adapters, but there is no built-in integration.
