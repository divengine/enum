<?php

namespace divengine\tests;

use divengine\enum;
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/fixtures.php';

class EnumTest extends TestCase
{
    public function testVersionMatchesComposer(): void
    {
        $composer = json_decode((string) file_get_contents(__DIR__ . '/../composer.json'), true);
        $this->assertSame($composer['version'], enum::getVersion());
    }

    public function testTheValueIsTheClassNameByDefault(): void
    {
        $this->assertSame(COOL::class, (new COOL())->getValue());
        $this->assertSame(COOL::class, (string) new COOL());
    }

    public function testACustomValue(): void
    {
        $this->assertSame('hot', (new HOT())->getValue());
        $this->assertSame('hot', (string) new HOT());
        $this->assertSame(3, (new LEVEL())->getValue());
        $this->assertSame('3', (string) new LEVEL());
    }

    public function testInstanceCreatesTheCalledClass(): void
    {
        $this->assertInstanceOf(FIRE::class, FIRE::instance());
        $this->assertInstanceOf(HOT::class, HOT::instance());
    }

    public function testGroupsAreTypes(): void
    {
        $fire = new FIRE();
        $this->assertInstanceOf(ExtremeTemperature::class, $fire);
        $this->assertInstanceOf(Temperature::class, $fire);
        $this->assertNotInstanceOf(NormalTemperature::class, $fire);

        $advice = fn (Temperature $t): string => $t->advice();
        $this->assertSame('Call the fire department', $advice($fire));
        $this->assertSame('Unknown', $advice(new COOL()));
    }

    public function testAValueThatCannotBeAString(): void
    {
        $this->expectException(\UnexpectedValueException::class);
        (string) new LIST_VALUE();
    }
}
