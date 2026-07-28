<?php

namespace CodeIgniter\Autoloader;

class Autoloader
{
    protected array $prefixes = [];

    public function __construct()
    {
        $this->prefixes['App\\'] = APPPATH;
        $this->prefixes['Config\\'] = APPPATH . 'Config/';
        $this->prefixes['CodeIgniter\\'] = SYSTEMPATH;
    }

    public function register()
    {
        spl_autoload_register([$this, 'loadClass']);
    }

    public function loadClass(string $class)
    {
        foreach ($this->prefixes as $prefix => $dir) {
            if (str_starts_with($class, $prefix)) {
                $relativeClass = substr($class, strlen($prefix));
                $file = $dir . str_replace('\\', '/', $relativeClass) . '.php';
                if (file_exists($file)) {
                    require_once $file;
                    return true;
                }
            }
        }
        return false;
    }
}
