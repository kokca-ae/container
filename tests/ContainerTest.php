<?php
use PHPUnit\Framework\TestCase;
use App\Container;

class ContainerTest extends TestCase
{
    public function testSingleton()
    {
        $container = new Container();
        $container->set('foo', fn() => new stdClass());
        $a = $container->get('foo');
        $b = $container->get('foo');
        $this->assertSame($a, $b); // singleton проверка
    }

    public function testAutoResolve()
    {
        $container = new Container();
        $container->set(Foo::class, Foo::class);
        $container->set(Bar::class, Bar::class);

        $bar = $container->get(Bar::class);
        $this->assertInstanceOf(Bar::class, $bar);
    }
}

class Foo {}
class Bar {
    public function __construct(Foo $foo) {}
}
