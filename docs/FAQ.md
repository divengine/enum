# FAQ

## Is this a replacement for native PHP enums?

No. PHP 8.1+ provides native enums and they are the recommended option for new
code on modern PHP. This library is a class-based pattern and does not replace
language-level enums.

## Why would I use this on PHP 8.1+?

You might want class inheritance, polymorphic methods, or compatibility with
legacy codebases. Native enums do not support inheritance.

## What does a value look like?

By default, the value is the class name. You can set a custom value by defining
a public `$value` on the subclass.

## How do I compare values?

Use `instanceof` for taxonomy checks. For string comparisons, cast the instance
to string or call `getValue()`.

## Does it support backed enums or cases?

No. There is no built-in registry or `cases()` list. You define classes and
instantiate them as needed.

## Can I integrate with native enums?

Not directly. You can create adapter classes or map native enum `name` or
`value` to a subclass `$value`, but this is not built in.

## What PHP versions are supported?

The package requires PHP 5.5 or higher: it uses `static::class`.
