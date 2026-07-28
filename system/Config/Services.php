<?php

namespace Config;

class Services
{
    public static function routes()
    {
        static $collection = null;
        if ($collection === null) {
            $collection = new class {
                public array $routes = [];
                public function setDefaultNamespace($ns) {}
                public function setDefaultController($c) {}
                public function setDefaultMethod($m) {}
                public function setTranslateURIDashes($b) {}
                public function set404Override($cb = null) {}
                public function setAutoRoute($b) {}
                public function get($from, $to) { $this->routes['GET'][$from] = $to; }
                public function post($from, $to) { $this->routes['POST'][$from] = $to; }
                public function group($prefix, $options, $cb = null) {
                    if (is_callable($options)) { $cb = $options; }
                    if (is_callable($cb)) { $cb($this); }
                }
            };
        }
        return $collection;
    }

    public static function codeigniter()
    {
        return new class {
            public function initialize() {}
            public function setContext($c) {}
            public function run() {
                // If native server or dev runner is invoked
            }
        };
    }
}
