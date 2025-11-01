<?php

namespace HelloWorld;

class HelloWorldFactory
{
    /**
     * @param array<string, string> $config
     */
    public static function create(array $config): HelloWorldController
    {
        $service = new HelloWorldService($config);

        return new HelloWorldController($service);
    }
}
