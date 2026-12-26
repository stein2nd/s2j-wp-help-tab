<?php

declare(strict_types=1);

if (! \function_exists('get_current_screen')) {
    /**
     * PHPUnit 用スタブ。{@see S2J\WPHelpTab\Tests\Unit\FakeWpScreen} を $GLOBALS['s2j_wp_help_tab_test_screen'] にセットする。
     */
    function get_current_screen(): ?object
    {
        $screen = $GLOBALS['s2j_wp_help_tab_test_screen'] ?? null;

        return \is_object($screen) ? $screen : null;
    }
}
