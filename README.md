# Hello World - Enterprise Edition

A PHP "Hello World" web application demonstrating enterprise-grade architecture patterns and clean code principles.

## Purpose

This project showcases how to implement a simple "Hello World" application using enterprise software development practices:

- **Clean Architecture** with layered separation
- **Dependency Injection** for loose coupling
- **Interface-based Design** for testability
- **Factory Pattern** for object creation
- **Configuration Management** via external JSON
- **Custom Autoloading** without Composer
- **Docker Containerization** for consistent environments

## Architecture

```
┌─────────────────────────────────────────┐
│ public/index.php (Entry Point)          │
│ ├─ Custom Autoloader                    │
│ ├─ Configuration Loading                │
│ └─ Exception Handling                   │
└─────────────────────────────────────────┘
                    │
┌─────────────────────────────────────────┐
│ HelloWorldFactory (Object Creation)     │
│ └─ Dependency Wiring                    │
└─────────────────────────────────────────┘
                    │
┌─────────────────────────────────────────┐
│ HelloWorldController (Presentation)     │
│ └─ Display Logic                        │
└─────────────────────────────────────────┘
                    │
┌─────────────────────────────────────────┐
│ HelloWorldService (Business Logic)      │
│ ├─ Implements HelloWorldInterface       │
│ └─ Greeting Generation                  │
└─────────────────────────────────────────┘
```

## Quick Start

### Prerequisites
- Docker & Docker Compose

### Running the Application

```bash
# Start the development environment
docker compose up -d

# View the application
open http://localhost:8008

# Stop the environment
docker compose down
```

### Running Tests

```bash
# Execute custom test suite
php tests/run_tests.php
```

## 📁 Project Structure

```
├── public/
│   └── index.php                  # Application entry point
├── src/
│   ├── HelloWorldInterface.php    # Service contract
│   ├── HelloWorldService.php      # Business logic
│   ├── HelloWorldController.php   # Presentation layer
│   └── HelloWorldFactory.php      # Object factory
├── config/
│   └── config.json                # Application configuration
├── tests/
|   ├── HelloWorldServiceTest.php  # Test definnition
│   └── run_tests.php              # Custom test framework
└── docker/
    └── Dockerfile                 # Container definition
```

## Configuration

Customize the greeting via `config/config.json`:

```json
{
    "greeting": "Hello",
    "target": "Enterprise World",
    "separator": ", "
}
```

## Development Features

- **PHP 8.4** with latest language features
- **Custom Autoloader** - No Composer dependency
- **Readonly Properties** for immutable dependencies  
- **Type Hints** for better code documentation
- **JSON Configuration** with fallback defaults
- **Docker Volume Mounting** for live code reloading

## Testing Philosophy

Uses a custom testing framework instead of PHPUnit to demonstrate:
- Native PHP assertions
- Manual dependency management
- Simple test patterns
- Console-based reporting

## Learning Outcomes

This "Enterprise Hello World" demonstrates:

1. **Separation of Concerns** - Each class has a single responsibility
2. **Dependency Inversion** - Dependencies flow toward abstractions
3. **Configuration Externalization** - Settings live outside code
4. **Factory Pattern** - Centralized object construction
5. **Interface Segregation** - Clean contracts between layers
6. **Error Handling** - Graceful failure management

Perfect for understanding enterprise PHP patterns without framework complexity!