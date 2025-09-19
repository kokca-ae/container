<?php
namespace App;

use ReflectionClass;
use ReflectionParameter;
use Exception;

class Container
{
    private array $bindings = [];
    private array $instances = [];

    // Регистрируем сервис
    public function set(string $name, callable|string $resolver, bool $singleton = true): void
    {
        $this->bindings[$name] = [
            'resolver' => $resolver,
            'singleton' => $singleton
        ];
    }

    // Получаем сервис
    public function get(string $name)
    {
        // Если уже есть singleton
        if (isset($this->instances[$name])) {
            return $this->instances[$name];
        }

        if (!isset($this->bindings[$name])) {
            // Попытка автозаполнения через класс
            if (!class_exists($name)) {
                throw new Exception("Service {$name} not found");
            }
            $object = $this->build($name);
        } else {
            $resolver = $this->bindings[$name]['resolver'];
            $object = is_callable($resolver) ? $resolver($this) : $this->build($resolver);
        }

        if (($this->bindings[$name]['singleton'] ?? true) === true) {
            $this->instances[$name] = $object;
        }

        return $object;
    }

    // Создание объекта с автозаполнением через constructor type-hints
    public function build(string $class)
    {
        $reflector = new ReflectionClass($class);
        $constructor = $reflector->getConstructor();

        if (is_null($constructor)) {
            return new $class;
        }

        $params = $constructor->getParameters();
        $dependencies = array_map(function(ReflectionParameter $param) {
            $type = $param->getType();
            if ($type && !$type->isBuiltin()) {
                return $this->get($type->getName());
            }

            if ($param->isDefaultValueAvailable()) {
                return $param->getDefaultValue();
            }

            throw new Exception("Cannot resolve class dependency {$param->name}");
        }, $params);

        return $reflector->newInstanceArgs($dependencies);
    }
}
