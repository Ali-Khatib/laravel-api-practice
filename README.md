# PHP CSV Player Parser

A lightweight PHP CLI application that parses player records from a CSV file into structured PHP arrays.

The parser maps values using CSV headers, supports different column orders, converts scores to integers, handles empty input, and rejects malformed or incomplete records using `InvalidArgumentException`.

## Requirements

- PHP CLI (version compatible with the dependencies in `composer.json`).
- Composer.
- Git (for cloning the repository).

## Installation

Clone the repository and install its dependencies:

```bash
git clone <repository-url>
cd laravel-api-practice
composer install
```

Composer installs the declared packages and generates the `vendor/` directory, including the autoloader. No manual installation or editing of vendor packages is required.

## Project Organization

The `src/` directory contains `Players.php`, which implements the CSV parsing and validation logic. The `run.php` file is the CLI entry point: it loads Composer's autoloader, reads `Players.csv`, calls the parser, and displays the results.

The `tests/` directory contains `PlayersTest.php`, which verifies the parser's behavior. `Players.csv` provides the input data.

Composer configuration is maintained in `composer.json` and `composer.lock`. The former declares dependencies and PSR-4 autoloading; the latter locks their resolved versions. `phpstan.neon` configures static analysis. Composer generates `vendor/`, which contains installed dependencies and the autoloader.

## Run

From the project root:

```bash
php run.php
```

The command reads `Players.csv` and prints the parsed records.

## Quality Checks and Tests

Run these commands from the project root.

**Laravel Pint**

```bash
vendor/bin/pint --test src tests run.php
```

Checks PHP coding style and formatting without modifying files. Use it to maintain consistent code conventions.

**PHPStan**

```bash
vendor/bin/phpstan analyse
```

Performs static analysis without executing the application. Detects potential type errors, undefined variables, invalid method calls, and other code issues.

**Pest**

```bash
vendor/bin/pest tests/PlayersTest.php
```

Runs the parser's automated tests:

1. Single player parsing.
2. Multiple player parsing.
3. Different CSV column orders.
4. Empty CSV input.
5. Invalid player data.
6. Rows with missing columns.

These tests verify expected behavior and help prevent regressions when the parser changes.