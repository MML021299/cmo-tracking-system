<?php

namespace Core;

class Container {
    protected $bindings = [];
    protected $instances = [];

    public function bind($key, $resolver) {
        $this->bindings[$key] = $resolver;
    }

    public function singleton($key, $resolver) {
        $this->bindings[$key] = $resolver;
        return $this;
    }

    public function resolve($key) {
        // Return cached instance if already built
        if (array_key_exists($key, $this->instances)) {
            return $this->instances[$key];
        }

        if (! array_key_exists($key, $this->bindings)) {
            throw new \Exception("No matching binding found for {$key}");
        }

        $resolver = $this->bindings[$key];
        $instance = call_user_func($resolver);

        $this->instances[$key] = $instance;

        return $instance;
    }
}