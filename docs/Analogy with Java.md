# Analogy with Java

Java enums are objects with behavior. Instead of a large switch statement, you
can call a method on the enum instance. This library mirrors that idea in PHP
by using classes and polymorphism.

Java example:

```java
public enum Temperature {
    HOT {
        @Override
        public void whatShouldIDo() {
            System.out.println("Drink water");
        }
    },
    COLD {
        @Override
        public void whatShouldIDo() {
            System.out.println("Wear a coat");
        }
    };

    public abstract void whatShouldIDo();
}
```

PHP example:

```php
<?php

abstract class Temperature extends divengine\enum
{
    public function whatShouldIDo(): void {}
}

class HOT extends Temperature
{
    public function whatShouldIDo(): void
    {
        echo 'Drink water';
    }
}

class COLD extends Temperature
{
    public function whatShouldIDo(): void
    {
        echo 'Wear a coat';
    }
}
```
