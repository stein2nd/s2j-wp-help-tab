#!/usr/bin/env php
<?php

declare(strict_types=1);

require __DIR__ . '/extract-msgids.php';

$root = dirname(__DIR__, 2);
$domain = 's2j-wp-help-tab';
$pot = $root . '/languages/' . $domain . '.pot';
$msgids = s2j_wp_help_tab_extract_msgids($root);

if ($msgids === array()) {
    fwrite(STDERR, "no msgids found\n");
    exit(1);
}

$now = gmdate('Y-m-d H:i+0000');
$header = <<<POT
# Copyright (C) {$now} S2J WP Help Tab
# This file is distributed under the GPL-3.0-or-later.
msgid ""
msgstr ""
"Project-Id-Version: S2J WP Help Tab\\n"
"Report-Msgid-Bugs-To: https://github.com/stein2nd/s2j-wp-help-tab/issues\\n"
"POT-Creation-Date: {$now}\\n"
"PO-Revision-Date: YEAR-MO-DA HO:MI+ZONE\\n"
"Last-Translator: \\n"
"Language-Team: \\n"
"MIME-Version: 1.0\\n"
"Content-Type: text/plain; charset=UTF-8\\n"
"Content-Transfer-Encoding: 8bit\\n"
"X-Domain: {$domain}\\n"


POT;

$body = '';
foreach ($msgids as $msgid) {
    $escaped = addcslashes($msgid, "\"\\\n");
    $body .= "msgid \"{$escaped}\"\nmsgstr \"\"\n\n";
}

if (! is_dir(dirname($pot))) {
    mkdir(dirname($pot), 0775, true);
}

file_put_contents($pot, $header . $body);