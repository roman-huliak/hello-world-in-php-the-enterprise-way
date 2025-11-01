<?php

namespace HelloWorld;

class HelloWorldController
{
    public function __construct(private readonly HelloWorldInterface $service)
    {
    }

    public function display(): void
    {
        echo $this->service->generateGreeting();
    }
}
