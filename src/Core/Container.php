<?php

declare(strict_types=1);

namespace App\Core;

use Closure;
use LogicException;
use ReflectionClass;
use ReflectionNamedType;
use ReflectionParameter;

final class Container
{
    /** @var array<string, Closure> */
    private array $factories = [];

    /** @var array<string, object> */
    private array $instances = [];

    public function __construct()
    {
        $this->instances[self::class] = $this;
    }

    public function set(string $id, Closure $factory): void
    {
        $this->factories[$id] = $factory;
    }

    public function get(string $id): object
    {
        return $this->instances[$id] ??= isset($this->factories[$id])
            ? ($this->factories[$id])($this)
            : $this->autowire($id);
    }

    private function autowire(string $className): object
    {
        if (!class_exists($className)) {
            throw new LogicException("La classe « $className » n'existe pas.");
        }

        $class = new ReflectionClass($className);

        if (!$class->isInstantiable()) {
            throw new LogicException("La classe « $className » ne peut pas être instanciée : ajoutez une recette avec set().");
        }

        $constructor = $class->getConstructor();

        if ($constructor === null) {
            return new $className();
        }

        $arguments = array_map(
            fn (ReflectionParameter $parameter): mixed => $this->resolveParameter($parameter, $className),
            $constructor->getParameters(),
        );

        return $class->newInstanceArgs($arguments);
    }

    private function resolveParameter(ReflectionParameter $parameter, string $className): mixed
    {
        if ($parameter->isDefaultValueAvailable()) {
            return $parameter->getDefaultValue();
        }

        $type = $parameter->getType();

        if ($type instanceof ReflectionNamedType && !$type->isBuiltin()) {
            return $this->get($type->getName());
        }

        throw new LogicException("Impossible de deviner « \${$parameter->getName()} » pour « $className » : ajoutez une recette avec set().");
    }
}
