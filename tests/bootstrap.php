<?php

declare(strict_types=1);

$autoload = dirname(__DIR__) . '/vendor/autoload.php';
if (! is_file($autoload)) {
    fwrite(STDERR, "Run composer install before PHPUnit.\n");
    exit(1);
}

require $autoload;

require __DIR__ . '/phpunit-wp-stubs.php';
