<?php

use HelloWorld\HelloWorldFactory;

// Autoloader
spl_autoload_register(function (string $class): void {
    $class = str_replace('HelloWorld\\', '', $class);
    $file = __DIR__.'/../src/'.$class.'.php';

    if (file_exists($file)) {
        require_once $file;
    }
});

try {
    $config = json_decode(
        file_get_contents(__DIR__.'/../config/config.json'),
        true
    );

    $controller = HelloWorldFactory::create($config);
    $controller->display();
} catch (Exception $e) {
    echo 'Enterprise Error: '.$e->getMessage();
}
