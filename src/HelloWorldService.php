<?php

namespace HelloWorld;

class HelloWorldService implements HelloWorldInterface
{
    /**
     * @param array<string, string> $config
     */
    public function __construct(private array $config)
    {
    }

    public function generateGreeting(): string
    {
        $greeting = $this->config['greeting'] ?? 'Hello';
        $target = $this->config['target'] ?? 'World';
        $separator = $this->config['separator'] ?? ' ';

        return $greeting.$separator.$target;
    }
}
