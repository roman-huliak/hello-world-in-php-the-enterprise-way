<?php

require_once __DIR__.'/../src/HelloWorldInterface.php';
require_once __DIR__.'/../src/HelloWorldService.php';

use HelloWorld\HelloWorldService;

class HelloWorldServiceTest
{
    public function testGenerateGreetingWithDefaultConfig(): void
    {
        $config = ['greeting' => 'Hello', 'target' => 'World', 'separator' => ' '];
        $service = new HelloWorldService($config);
        assert('Hello World' === $service->generateGreeting());
        echo "✓ Test passed: Default greeting\n";
    }

    public function testGenerateGreetingWithCustomConfig(): void
    {
        $config = ['greeting' => 'Hi', 'target' => 'Universe', 'separator' => ', '];
        $service = new HelloWorldService($config);
        assert('Hi, Universe' === $service->generateGreeting());
        echo "✓ Test passed: Custom greeting\n";
    }

    public function testGenerateGreetingWithEmptyConfig(): void
    {
        $service = new HelloWorldService([]);
        assert('Hello World' === $service->generateGreeting());
        echo "✓ Test passed: Empty config defaults\n";
    }

    public function runAllTests(): void
    {
        echo "Running HelloWorldService Test Suite...\n";
        $this->testGenerateGreetingWithDefaultConfig();
        $this->testGenerateGreetingWithCustomConfig();
        $this->testGenerateGreetingWithEmptyConfig();
        echo "All tests passed! ✓\n";
    }
}
