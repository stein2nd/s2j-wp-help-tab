<?php

declare(strict_types=1);

namespace S2J\WPHelpTab\Tests\Unit;

/**
 * Records {@see add_help_tab()} calls for HelpTabRegistrar boundary tests.
 */
final class FakeWpScreen
{
    /** @var list<array{id: string, title: string, content: string}> */
    public array $helpTabs = array();

    /**
     * WordPress {@see \WP_Screen::add_help_tab()} と同型 (snake_case 意図的)。
     *
     * @param array{id: string, title: string, content: string} $args
     */
    // phpcs:ignore PSR1.Methods.CamelCapsMethodName.NotCamelCaps -- WP API 互換
    public function add_help_tab(array $args): void
    {
        $this->helpTabs[] = $args;
    }
}
