<?php

/**
 * CodeIgniter 4 Core Common Functions
 */

if (!function_exists('base_url')) {
    function base_url(string $path = ''): string {
        $baseUrl = getenv('app.baseURL') ?: 'http://localhost:8080/';
        return rtrim($baseUrl, '/') . '/' . ltrim($path, '/');
    }
}

if (!function_exists('esc')) {
    function esc($data, string $context = 'html') {
        if (is_array($data)) {
            return array_map(fn($v) => esc($v, $context), $data);
        }
        return htmlspecialchars((string)($data ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('view')) {
    function view(string $name, array $data = []): string {
        $viewPath = APPPATH . 'Views/' . str_replace('.', '/', $name) . '.php';
        if (!file_exists($viewPath)) {
            trigger_error("View file not found: {$viewPath}", E_USER_ERROR);
        }
        extract($data);
        ob_start();
        include $viewPath;
        return ob_get_clean();
    }
}

if (!function_exists('redirect')) {
    function redirect() {
        return new class {
            public function to(string $uri) {
                $url = (str_starts_with($uri, 'http://') || str_starts_with($uri, 'https://')) ? $uri : base_url($uri);
                header("Location: {$url}");
                exit;
            }
            public function back() {
                $referer = $_SERVER['HTTP_REFERER'] ?? base_url();
                header("Location: {$referer}");
                exit;
            }
            public function with(string $key, $value) {
                $_SESSION['_flash'][$key] = $value;
                return $this;
            }
            public function withInput() {
                $_SESSION['_old_input'] = $_POST;
                return $this;
            }
        };
    }
}

if (!function_exists('session')) {
    function session() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        return new class {
            public function get(string $key) {
                return $_SESSION[$key] ?? null;
            }
            public function set($data, $value = null) {
                if (is_array($data)) {
                    foreach ($data as $k => $v) {
                        $_SESSION[$k] = $v;
                    }
                } else {
                    $_SESSION[$data] = $value;
                }
            }
            public function getFlashdata(string $key) {
                $val = $_SESSION['_flash'][$key] ?? null;
                unset($_SESSION['_flash'][$key]);
                return $val;
            }
            public function destroy() {
                session_destroy();
            }
        };
    }
}

if (!function_exists('helper')) {
    function helper($helpers) {
        $helpers = is_array($helpers) ? $helpers : [$helpers];
        foreach ($helpers as $h) {
            $file = APPPATH . 'Helpers/' . $h . '_helper.php';
            if (file_exists($file)) {
                require_once $file;
            }
        }
    }
}

if (!function_exists('uri_string')) {
    function uri_string(): string {
        $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
        return trim($path, '/');
    }
}

if (!function_exists('old')) {
    function old(string $key, $default = null) {
        return $_SESSION['_old_input'][$key] ?? $default;
    }
}
