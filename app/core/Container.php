<?php

namespace App\Core;

/**
 * Contenedor de Inyección de Dependencias (IoC Container)
 * Resuelve dependencias automáticamente por type-hinting del constructor
 */
class Container
{

    private array $bindings = [];
    private array $singletons = [];
    private array $instances = [];

    /**
     * Registrar un binding (interfaz → implementación)
     */
    public function bind(string $abstract, $concrete = null): void
    {
        $this->bindings[$abstract] = $concrete ?? $abstract;
    }

    /**
     * Registrar un singleton (se resuelve una sola vez)
     */
    public function singleton(string $abstract, $concrete = null): void
    {
        $this->singletons[$abstract] = $concrete ?? $abstract;
    }

    /**
     * Registrar una instancia existente
     */
    public function instance(string $abstract, $instance): void
    {
        $this->instances[$abstract] = $instance;
    }

    /**
     * Resolver una dependencia
     */
    public function make(string $abstract): object
    {
        // 1. Si ya existe una instancia registrada, devolverla
        if (isset($this->instances[$abstract])) {
            return $this->instances[$abstract];
        }

        // 2. Si es un singleton ya resuelto, devolverlo
        if (isset($this->singletons[$abstract]) && isset($this->instances[$abstract])) {
            return $this->instances[$abstract];
        }

        // 3. Determinar la clase concreta
        $concrete = $this->bindings[$abstract]
            ?? $this->singletons[$abstract]
            ?? $abstract;

        // 4. Si es un callable (factory), ejecutarlo
        if (is_callable($concrete)) {
            $instance = $concrete($this);
        } else {
            $instance = $this->build($concrete);
        }

        // 5. Si es singleton, guardar la instancia
        if (isset($this->singletons[$abstract])) {
            $this->instances[$abstract] = $instance;
        }

        return $instance;
    }

    /**
     * Construir una instancia resolviendo dependencias del constructor
     */
    private function build(string $className): object
    {
        if (!class_exists($className)) {
            throw new \RuntimeException("La clase {$className} no existe");
        }

        $reflection = new \ReflectionClass($className);

        if (!$reflection->isInstantiable()) {
            throw new \RuntimeException("La clase {$className} no es instanciable");
        }

        $constructor = $reflection->getConstructor();

        // Sin constructor → instanciar directamente
        if ($constructor === null) {
            return new $className();
        }

        $parameters = $constructor->getParameters();
        $dependencies = [];

        foreach ($parameters as $param) {
            $type = $param->getType();

            if ($type === null || $type->isBuiltin()) {
                // Si tiene valor por defecto, usarlo
                if ($param->isDefaultValueAvailable()) {
                    $dependencies[] = $param->getDefaultValue();
                } else {
                    throw new \RuntimeException(
                        "No se puede resolver el parámetro \${$param->getName()} de {$className}"
                    );
                }
            } else {
                // Resolver la dependencia recursivamente
                $dependencies[] = $this->make($type->getName());
            }
        }

        return $reflection->newInstanceArgs($dependencies);
    }

    /**
     * Verificar si un binding existe
     */
    public function has(string $abstract): bool
    {
        return isset($this->bindings[$abstract])
            || isset($this->singletons[$abstract])
            || isset($this->instances[$abstract]);
    }
}
