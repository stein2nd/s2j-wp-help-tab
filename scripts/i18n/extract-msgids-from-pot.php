#!/usr/bin/env php
<?php

declare(strict_types=1);

$pot = $argv[1] ?? '';
if ($pot === '' || ! is_readable($pot)) {
    fwrite(STDERR, "usage: extract-msgids-from-pot.php path/to/file.pot\n");
    exit(1);
}

$content = file_get_contents($pot);
if ($content === false) {
    exit(1);
}

if (preg_match_all('/^msgid "(.*)"$/m', $content, $matches) === false) {
    exit(0);
}

foreach ($matches[1] as $raw) {
    if ($raw === '') {
        continue;
    }
    echo stripcslashes($raw) . "\n";
}