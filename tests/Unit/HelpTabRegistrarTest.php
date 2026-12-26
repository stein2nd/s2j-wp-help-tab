<?php

declare(strict_types=1);

namespace S2J\WPHelpTab\Tests\Unit;

use PHPUnit\Framework\TestCase;
use S2J\WPHelpTab\ContentKind;
use S2J\WPHelpTab\HelpTabContentBuilder;
use S2J\WPHelpTab\HelpTabRegistrar;
use S2J\WPHelpTab\ParsedownMarkdownConverter;

final class HelpTabRegistrarTest extends TestCase
{
    private FakeWpScreen $screen;

    protected function setUp(): void
    {
        $this->screen = new FakeWpScreen();
        $GLOBALS['s2j_wp_help_tab_test_screen'] = $this->screen;
    }

    protected function tearDown(): void
    {
        unset($GLOBALS['s2j_wp_help_tab_test_screen']);
        $this->screen->helpTabs = array();
    }

    public function testRegisterNoOpWhenScreenIsNull(): void
    {
        $GLOBALS['s2j_wp_help_tab_test_screen'] = null;

        HelpTabRegistrar::create($this->builderWithPassthroughSanitizer())
            ->idPrefix('pfx-')
            ->tab('about', 'About', 'Hi', ContentKind::MarkdownString)
            ->register();

        self::assertSame(array(), $this->screen->helpTabs);
    }

    public function testRegisterAddsHelpTabsWithIdPrefixAndBuiltContent(): void
    {
        HelpTabRegistrar::create($this->builderWithPassthroughSanitizer())
            ->idPrefix('my-plugin-')
            ->tab('about', 'About', '# Hello', ContentKind::MarkdownString)
            ->tab('license', 'License', 'plain', ContentKind::MarkdownString)
            ->register();

        self::assertCount(2, $this->screen->helpTabs);
        self::assertSame('my-plugin-about', $this->screen->helpTabs[0]['id']);
        self::assertSame('About', $this->screen->helpTabs[0]['title']);
        self::assertStringContainsString('<h1>Hello</h1>', $this->screen->helpTabs[0]['content']);
        self::assertSame('my-plugin-license', $this->screen->helpTabs[1]['id']);
    }

    private function builderWithPassthroughSanitizer(): HelpTabContentBuilder
    {
        return new HelpTabContentBuilder(
            new ParsedownMarkdownConverter(),
            new PassthroughHtmlSanitizer(),
        );
    }
}
