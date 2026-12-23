#!/usr/bin/env php
<?php

declare(strict_types=1);

/**
 * Enforce: user-facing literals in src/ only on lines using MessageTranslator::translate().
 *
 * Usage: php scripts/i18n/lint-src.php [project-root]
 */

$root = isset($argv[1]) ? $argv[1] : dirname(__DIR__, 2);
$src = $root . '/src';

if (! is_dir($src)) {
    fwrite(STDERR, "src/ not found under {$root}\n");
    exit(1);
}

$errors = array();

foreach (glob($src . '/*.php') ?: array() as $file) {
    $basename = basename($file);
    if ($basename === 'MessageTranslator.php') {
        continue;
    }

    $lines = file($file, FILE_IGNORE_NEW_LINES);
    if ($lines === false) {
        continue;
    }

    $content = implode("\n", $lines);
    if (preg_match('/\b__\s*\(|_e\s*\(|esc_html__\s*\(/', $content) === 1) {
        $errors[] = "{$basename}: use MessageTranslator::translate() instead of direct WordPress i18n functions";
    }

    $userFacingFiles = array(
        'HelpTabContentBuilder.php',
        'HelpTabRegistrar.php',
    );

    if (! in_array($basename, $userFacingFiles, true)) {
        continue;
    }

    foreach ($lines as $index => $line) {
        $lineNumber = $index + 1;

        if (preg_match_all("/'((?:\\\\'|[^'])*)'/", $line, $single) !== false) {
            foreach ($single[1] as $raw) {
                check_literal($errors, $basename, $lineNumber, stripcslashes($raw), $line);
            }
        }

        if (preg_match_all('/"((?:\\\\"|[^"])*)"/', $line, $double) !== false) {
            foreach ($double[1] as $raw) {
                check_literal($errors, $basename, $lineNumber, stripcslashes($raw), $line);
            }
        }
    }
}

if ($errors !== array()) {
    foreach ($errors as $message) {
        fwrite(STDERR, "i18n-lint: {$message}\n");
    }
    exit(1);
}

fwrite(STDOUT, "i18n-lint: src/ OK\n");
exit(0);

/**
 * @param list<string> $errors
 */
function check_literal(array &$errors, string $basename, int $lineNumber, string $value, string $line): void
{
    if (! is_user_facing_literal($value)) {
        return;
    }

    if (is_plugin_header_marker($value)) {
        return;
    }

    if (! str_contains($line, 'MessageTranslator::translate')) {
        $errors[] = "{$basename}:{$lineNumber}: user-facing string must use MessageTranslator::translate() on this line";
    }
}

function is_plugin_header_marker(string $value): bool
{
    return $value === 'Plugin Name' || $value === 'Version';
}

function is_user_facing_literal(string $value): bool
{
    if ($value === '' || strlen($value) < 8) {
        return false;
    }

    if (str_starts_with($value, '/') && str_contains($value, '/')) {
        return false;
    }

    if (! preg_match('/[A-Za-z]/', $value)) {
        return false;
    }

    if (str_contains($value, '/') || str_contains($value, '\\')) {
        return false;
    }

    if (str_starts_with($value, '<') || str_starts_with($value, '**')) {
        return false;
    }

    if (preg_match('/^[\w\-]+$/', $value) === 1) {
        return false;
    }

    return str_contains($value, ' ') || str_ends_with($value, '.');
}