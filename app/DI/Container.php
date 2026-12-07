<?php
class Container
{
    private array $definitions;
    private array $instances = [];

    public function __construct(array $definitions = [])
    {
        $this->definitions = $definitions;
    }

    public function set(string $id, object $instance): void
    {
        $this->instances[$id] = $instance;
    }

    public function has(string $id): bool
    {
        return isset($this->instances[$id])
            || isset($this->definitions[$id])
            || class_exists($id);
    }

    public function get(string $id): object
    {
        if (isset($this->instances[$id])) {
            return $this->instances[$id];
        }

        if (isset($this->definitions[$id])) {
            $definition = $this->definitions[$id];

            if (is_callable($definition)) {
                return $this->instances[$id] = $definition($this);
            }

            if (is_string($definition)) {
                return $this->instances[$id] = $this->resolveClass($definition);
            }

            if (is_object($definition)) {
                return $this->instances[$id] = $definition;
            }
        }

        return $this->instances[$id] = $this->resolveClass($id);
    }

    private function resolveClass(string $class): object
    {
        if (!class_exists($class)) {
            throw new RuntimeException("Không tìm thấy class để khởi tạo: {$class}");
        }

        $reflection = new ReflectionClass($class);
        if (!$reflection->isInstantiable()) {
            throw new RuntimeException("Không thể khởi tạo trực tiếp {$class} (interface hoặc abstract). Hãy đăng ký trong addDefinitions().");
        }

        $constructor = $reflection->getConstructor();
        if (!$constructor || $constructor->getNumberOfParameters() === 0) {
            return new $class();
        }

        $dependencies = [];
        foreach ($constructor->getParameters() as $param) {
            $type = $param->getType();

            if ($type instanceof ReflectionNamedType && !$type->isBuiltin()) {
                $dependencies[] = $this->get($type->getName());
            } elseif ($param->isDefaultValueAvailable()) {
                $dependencies[] = $param->getDefaultValue();
            } else {
                throw new RuntimeException(
                    "Không thể tự tiêm tham số \${$param->getName()} cho class {$class}"
                );
            }
        }

        return $reflection->newInstanceArgs($dependencies);
    }
}
