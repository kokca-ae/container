<?php
require __DIR__ . '/vendor/autoload.php';

use App\Container;

class Foo {}
class Bar {
    public function __construct(Foo $foo) {}
}

$container = new Container();
$container->set(Foo::class, Foo::class); // singleton
$bar = $container->get(Bar::class); // автоматически создаст Foo
var_dump($bar);
