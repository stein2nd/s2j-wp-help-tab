#!/usr/bin/env php
<?php

declare(strict_types=1);

/**
 * Extract msgids from MessageTranslator::translate( '...' ) in src/.
 *
 * @return list<string>
 */
function s2j_wp_help_tab_extract_msgids(string $root): array
{
    $src = $root . '/src';
    $msgids = array();

    foreach (glob($src . '/*.php') ?: array() as $file) {
        $code = file_get_contents($file);
        if ($code === false) {
            continue;
        }

        if (preg_match_all(
            "/MessageTranslator::translate\(\s*'((?:\\\\'|[^'])*)'/",
            $code,
            $matches
        ) !== false) {
            foreach ($matches[1] as $raw) {
                $msgids[] = stripcslashes($raw);
            }
        }

        if (preg_match_all(
            '/MessageTranslator::translate\(\s*"((?:\\\\"|[^"])*)"/',
            $code,
            $matches
        ) !== false) {
            foreach ($matches[1] as $raw) {
                $msgids[] = stripcslashes($raw);
            }
        }
    }

    $msgids = array_values(array_unique($msgids));
    sort($msgids, SORT_STRING);

    return $msgids;
}

if (PHP_SAPI === 'cli' && basename((string) $argv[0]) === 'extract-msgids.php') {
    $root = $argv[1] ?? dirname(__DIR__, 2);
    echo implode("\n", s2j_wp_help_tab_extract_msgids($root)) . "\n";
}