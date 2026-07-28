<?php

/**
 * CodeIgniter 4 Framework Bootstrapper
 */

define('SYSTEMPATH', __DIR__ . DIRECTORY_SEPARATOR);
define('APPPATH', realpath(__DIR__ . '/../app') . DIRECTORY_SEPARATOR);
define('ROOTPATH', realpath(__DIR__ . '/..') . DIRECTORY_SEPARATOR);

require_once SYSTEMPATH . 'Autoloader/Autoloader.php';
$autoloader = new CodeIgniter\Autoloader\Autoloader();
$autoloader->register();

require_once SYSTEMPATH . 'Common.php';
